<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        // filter date range
        if ($start = $request->query('start_date')) {
            $query->whereDate('created_at', '>=', $start);
        }
        if ($end = $request->query('end_date')) {
            $query->whereDate('created_at', '<=', $end);
        }

        // filter level (kita mapping dari action)
        if ($level = $request->query('level')) {
            $level = strtolower($level);
            $query->whereIn('action', $this->actionsByLevel($level));
        }

        // filter user (by role atau by name sederhana)
        if ($user = $request->query('user')) {
            $user = strtolower($user);
            if ($user === 'sistem') {
                $query->whereNull('user_id');
            } else {
                $query->whereHas('user', function ($q) use ($user) {
                    // bisa role atau nama
                    $q->where('role', $user)->orWhere('name', 'like', "%{$user}%");
                });
            }
        }

        $perPage = $request->integer('per_page') ?: 10;
        $paginated = $query->paginate($perPage);

        return response()->json([
            'data' => $paginated->items(),
            'pagination' => [
                'current_page' => $paginated->currentPage(),
                'last_page'    => $paginated->lastPage(),
                'per_page'     => $paginated->perPage(),
                'total'        => $paginated->total(),
            ],
        ]);
    }

    public function show(ActivityLog $activityLog)
    {
        return response()->json([
            'data' => $activityLog->load('user'),
        ]);
    }

    public function stats(Request $request)
    {
        // pakai filter yang sama agar stats ikut filter (opsional)
        $query = ActivityLog::query();

        if ($start = $request->query('start_date')) {
            $query->whereDate('created_at', '>=', $start);
        }
        if ($end = $request->query('end_date')) {
            $query->whereDate('created_at', '<=', $end);
        }

        $total = (clone $query)->count();
        $critical = (clone $query)->whereIn('action', $this->actionsByLevel('critical'))->count();
        $warning  = (clone $query)->whereIn('action', $this->actionsByLevel('warning'))->count();

        // success rate sederhana: success / total
        $successCount = (clone $query)->whereIn('action', $this->actionsByLevel('success'))->count();
        $successRate = $total > 0 ? round(($successCount / $total) * 100, 1) : 0;

        return response()->json([
            'total'       => $total,
            'critical'    => $critical,
            'warning'     => $warning,
            'successRate' => $successRate,
        ]);
    }

    public function exportCsv(Request $request)
    {
        // export sesuai filter
        $query = ActivityLog::with('user')->latest();

        if ($start = $request->query('start_date')) {
            $query->whereDate('created_at', '>=', $start);
        }
        if ($end = $request->query('end_date')) {
            $query->whereDate('created_at', '<=', $end);
        }
        if ($level = $request->query('level')) {
            $query->whereIn('action', $this->actionsByLevel(strtolower($level)));
        }
        if ($user = $request->query('user')) {
            $user = strtolower($user);
            if ($user === 'sistem') {
                $query->whereNull('user_id');
            } else {
                $query->whereHas('user', function ($q) use ($user) {
                    $q->where('role', $user)->orWhere('name', 'like', "%{$user}%");
                });
            }
        }

        $rows = $query->get();

        $csv = "Timestamp,Level,User,Aksi,Deskripsi,IP\n";
        foreach ($rows as $r) {
            $level = $this->levelFromAction($r->action);
            $userName = $r->user ? $r->user->name : 'Sistem/Unknown';
            $csv .= sprintf(
                "\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\"\n",
                $r->created_at,
                $level,
                str_replace('"','""',$userName),
                str_replace('"','""',$r->action),
                str_replace('"','""', $r->description ?? ''),
                $r->ip_address ?? ''
            );
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="activity_logs.csv"',
        ]);
    }

    public function purgeOld(Request $request)
    {
        // hapus log lebih lama dari N hari (default 30)
        $days = $request->integer('days') ?: 30;
        $cutoff = Carbon::now()->subDays($days);

        $deleted = ActivityLog::where('created_at', '<', $cutoff)->delete();

        return response()->json([
            'message' => "Deleted {$deleted} logs older than {$days} days.",
        ]);
    }

    // ===== helper mapping action -> level =====

    private function levelFromAction(string $action): string
    {
        $action = strtolower($action);

        // kamu bisa ubah mapping sesuai kebutuhanmu
        if (in_array($action, ['login_failed', 'unauthorized_access', 'malicious_upload'])) return 'Critical';
        if (in_array($action, ['suspicious_activity', 'upload_warning'])) return 'Warning';
        if (in_array($action, ['login_success', 'incident_resolved'])) return 'Success';

        return 'Info';
    }

    private function actionsByLevel(string $level): array
    {
        return match ($level) {
            'critical' => ['login_failed', 'unauthorized_access', 'malicious_upload'],
            'warning'  => ['suspicious_activity', 'upload_warning'],
            'success'  => ['login_success', 'incident_resolved'],
            'info'     => ['submit_incident', 'update_incident_status', 'create_investigation', 'create_final_report'],
            default    => ['login_failed','unauthorized_access','malicious_upload','suspicious_activity','upload_warning','login_success','incident_resolved','submit_incident','update_incident_status','create_investigation','create_final_report'],
        };
    }
}
