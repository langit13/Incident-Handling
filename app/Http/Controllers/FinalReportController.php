<?php

namespace App\Http\Controllers;

use App\Models\FinalReport;
use Illuminate\Http\Request;

class FinalReportController extends Controller
{
    public function index(Request $request)
    {
        $query = FinalReport::with('incident')->latest();

        if ($perPage = $request->integer('per_page')) {
            $paginated = $query->paginate($perPage);

            return response()->json([
                'data'       => $paginated->items(),
                'pagination' => [
                    'current_page' => $paginated->currentPage(),
                    'last_page'    => $paginated->lastPage(),
                    'total'        => $paginated->total(),
                ],
            ]);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function store(Request $request)
    {
        // validasi sesuai nama field yang dikirim FE
        $validated = $request->validate([
            'incident_id'     => 'required|integer|exists:incidents,id',
            'report_number'   => 'required|string|max:50',
            'title'           => 'required|string|max:255',
            'report_date'     => 'required|date',          // ✅ pakai report_date
            'incident_type'   => 'required|string|max:100',
            'summary'         => 'required|string',
            'analysis'        => 'required|string',
            'recovery'        => 'required|string',
            'recommendations' => 'required|string',
            'investigator'    => 'required|string|max:255',
            'status'          => 'nullable|string|max:50',
            'teknik_investigasi' => 'required|string',
        ]);

        // mapping ke kolom tabel
        $data = [
            'incident_id'        => $validated['incident_id'],
            'report_number'      => $validated['report_number'],
            'title'              => $validated['title'],
            'report_date'        => $validated['report_date'],        // ✅
            'incident_type'      => $validated['incident_type'],
            'summary'            => $validated['summary'],
            'teknik_investigasi' => $request->input('teknik_investigasi', ''), // opsional
            'analisis_temuan'    => $validated['analysis'],
            'tindakan_pemulihan' => $validated['recovery'],
            'rekomendasi'        => $validated['recommendations'],
            'investigator'       => $validated['investigator'],
            'status'             => $validated['status'] ?? 'Complete',
        ];

        $finalReport = FinalReport::create($data)->load('incident');

        return response()->json([
            'data' => $finalReport,
        ], 201);
    }
}
