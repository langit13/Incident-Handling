<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Evidence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // pakai reported_by, bukan user_id
        $incidents = Incident::where('reported_by', $user->id)
            ->orderBy('created_at', 'desc')
            ->get([
                'id',
                'email_diretas',
                'kategori',
                'status',
                'waktu_kejadian',
                'created_at',
            ]);

        return response()->json([
            'incidents' => $incidents,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        // 1. Validasi input
        $data = $request->validate([
            'nama_lengkap'   => 'required|string|max:255',
            'nim'            => 'required|string|max:50',
            'email_diretas'  => 'required|email',
            'kategori'       => 'required|string|max:100',
            'kronologi'      => 'required|string',
            'bukti'          => 'nullable|file|mimes:jpg,jpeg,png,pdf,txt,log|max:4096',
        ]);

        // (opsional) cek apakah nim input sama dengan nim user yang login
        if ($user->nim && $user->nim !== $data['nim']) {
            return response()->json([
                'message' => 'NIM pada form tidak sesuai dengan akun yang login.',
            ], 422);
        }

        // 2. Buat record incident
        $incident = Incident::create([
            'reported_by'    => $user->id,
            'nama_mahasiswa' => $data['nama_lengkap'],
            'nim'            => $data['nim'],
            'email_diretas'  => $data['email_diretas'],
            'kategori'       => $data['kategori'],
            'kronologi'      => $data['kronologi'],
            'waktu_kejadian' => now(),                  // sementara pakai waktu submit
            'severity'       => null,                   // nanti diisi IRT
            'status'         => 'submitted',            // default workflow
        ]);

        // 3. Jika ada bukti file → simpan ke storage + tabel evidences
        if ($request->hasFile('bukti')) {
            $path = $request->file('bukti')->store('evidences', 'public');

            Evidence::create([
                'incident_id' => $incident->id,
                'uploaded_by' => $user->id,
                'file_path'   => $path,
                'keterangan'  => 'Bukti pendukung dari pelapor',
            ]);
        }

        // 4. Response JSON
        return response()->json([
            'message'  => 'Laporan insiden berhasil dikirim.',
            'incident' => [
                'id'             => $incident->id,
                'nama_lengkap'   => $incident->nama_mahasiswa,
                'nim'            => $incident->nim,
                'email_diretas'  => $incident->email_diretas,
                'kronologi'      => $incident->kronologi,
                'status'         => $incident->status,
                'waktu_kejadian' => $incident->waktu_kejadian,
            ],
        ], 201);
    }

    // use App\Models\Incident;

        public function statsForIrt()
    {
        // total semua insiden
        $total = Incident::count();

        // severity critical → pakai 'high' (lihat kolom severity di screenshot)
        $critical = Incident::where('severity', 'high')->count();

        // status selesai (kalau nanti kamu pakai 'resolved' / 'closed', tinggal tambah di sini)
        $resolved = Incident::whereIn('status', ['resolved', 'closed', 'done'])->count();

        // dalam proses (pakai status 'investigating')
        $inProgress = Incident::where('status', 'investigating')->count();

        // kategori dari kolom `kategori`
        $phishing   = Incident::where('kategori', 'phishing')->count();
        $malware    = Incident::where('kategori', 'malware')->count();
        $network    = Incident::where('kategori', 'network')->count();      // kalau belum ada, akan tetap 0
        $dataBreach = Incident::where('kategori', 'data_breach')->count(); // sesuaikan nanti kalau kamu punya nama lain

        return response()->json([
            'totalIncidents'      => $total,
            'criticalIncidents'   => $critical,
            'resolvedIncidents'   => $resolved,
            'inProgressIncidents' => $inProgress,
            'phishingIncidents'   => $phishing,
            'malwareIncidents'    => $malware,
            'networkIncidents'    => $network,
            'dataBreachIncidents' => $dataBreach,
        ]);
    }


        /**
     * LIST semua insiden untuk IRT + filter + pagination.
     * GET /irt/incidents?status=&kategori=&severity=&search=&per_page=&page=
     */
    // app/Http/Controllers/IncidentController.php

    public function irtIndex(Request $request)
    {
        $query = Incident::with(['pelapor', 'evidences'])   // ⬅️ tambahkan evidences
            ->orderBy('created_at', 'desc');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($kategori = $request->query('kategori')) {
            $query->where('kategori', $kategori);
        }

        if ($severity = $request->query('severity')) {
            $query->where('severity', $severity);
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_mahasiswa', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%")
                    ->orWhere('email_diretas', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('kronologi', 'like', "%{$search}%");
            });
        }

        $perPage   = (int) $request->query('per_page', 10);
        $incidents = $query->paginate($perPage);

        $mapped = $incidents->getCollection()->map(function (Incident $incident) {
            return [
                // dipakai di dua halaman
                'id'          => 'INC-' . str_pad($incident->id, 3, '0', STR_PAD_LEFT),
                'raw_id'      => $incident->id,
                'title'       => ($incident->kategori ?? '-') . ' - ' . ($incident->email_diretas ?? 'Tanpa judul'),
                'category'    => $incident->kategori,
                'priority'    => $incident->severity ?? 'medium',
                'status'      => $incident->status ?? 'submitted',
                'reporter'    => $incident->nama_mahasiswa,
                'reporter_email' => $incident->email_diretas,
                'date'        => optional($incident->waktu_kejadian ?? $incident->created_at)->format('Y-m-d H:i'),
                'description' => $incident->kronologi,

                // field mentah yang kamu butuh di incoming.blade
                'kategori'       => $incident->kategori,
                'email_diretas'  => $incident->email_diretas,
                'severity'       => $incident->severity,
                'nama_mahasiswa' => $incident->nama_mahasiswa,
                'waktu_kejadian' => $incident->waktu_kejadian,
                'created_at'     => $incident->created_at,

                // evidences + url file
                'evidences' => $incident->evidences->map(function ($ev) {
                    return [
                        'id'         => $ev->id,
                        'file_path'  => $ev->file_path,              // contoh: evidences/abc.pdf
                        'keterangan' => $ev->keterangan,
                        'file_url'   => asset('storage/' . $ev->file_path),
                    ];
                }),
            ];
        });

        $incidents->setCollection($mapped);

        return response()->json($incidents);
    }


    /**
     * IRT membuat insiden baru dari panel manajemen.
     * POST /irt/incidents
     */
    public function irtStore(Request $request)
    {
        $irt = $request->user(); // user dengan role 'irt'

        $data = $request->validate([
            'nama_mahasiswa' => 'required|string|max:255',
            'nim'            => 'required|string|max:50',
            'email_diretas'  => 'required|string|max:255',
            'kategori'       => 'required|string|max:100',
            'kronologi'      => 'required|string',
            'severity'       => 'required|string|in:high,medium,low',
            'status'         => 'nullable|string|in:progress,resolved,closed,submitted',
        ]);

        $incident = Incident::create([
            'reported_by'    => $irt->id, // atau bisa nanti diisi id mahasiswa kalau data tersedia
            'nama_mahasiswa' => $data['nama_mahasiswa'],
            'nim'            => $data['nim'],
            'email_diretas'  => $data['email_diretas'],
            'kategori'       => $data['kategori'],
            'kronologi'      => $data['kronologi'],
            'waktu_kejadian' => now(),
            'severity'       => $data['severity'],
            'status'         => $data['status'] ?? 'submitted',
        ]);

        return response()->json([
            'message'  => 'Insiden berhasil dibuat.',
            'incident' => $incident,
        ], 201);
    }

    /**
     * Detail satu insiden untuk IRT.
     * GET /irt/incidents/{incident}
     */
    public function irtShow(Incident $incident)
    {
        $incident->load(['pelapor', 'evidences']);

        return response()->json([
            'incident'  => $incident,
            'evidences' => $incident->evidences,
        ]);
    }

    /**
     * Update full data insiden dari panel IRT.
     * PUT /irt/incidents/{incident}
     */
    public function irtUpdate(Request $request, Incident $incident)
    {
        $data = $request->validate([
            'kategori'       => 'sometimes|string|max:100',
            'kronologi'      => 'sometimes|string',
            'severity'       => 'sometimes|string|in:high,medium,low',
            'status' => 'sometimes|string|in:submitted,investigating,recovered,closed',
            'waktu_kejadian' => 'sometimes|date',
        ]);

        $incident->fill($data);
        $incident->save();

        return response()->json([
            'message'  => 'Insiden berhasil diperbarui.',
            'incident' => $incident,
        ]);
    }

    /**
     * Khusus ganti status (dipakai tombol "changeStatus" di front-end).
     * PATCH /irt/incidents/{incident}/status
     */
    public function irtUpdateStatus(Request $request, Incident $incident)
    {
        $data = $request->validate([
            'status' => 'required|string|in:submitted,investigating,recovered,closed',
        ]);

        $incident->status = $data['status'];
        $incident->save();

        return response()->json([
            'message'  => 'Status insiden berhasil diubah.',
            'incident' => $incident,
        ]);
    }


    /**
     * Hapus insiden (dan sekaligus hapus evidences + file).
     * DELETE /irt/incidents/{incident}
     */
    public function irtDestroy(Incident $incident)
    {
        // hapus file evidence di storage
        foreach ($incident->evidences as $evidence) {
            if ($evidence->file_path && Storage::disk('public')->exists($evidence->file_path)) {
                Storage::disk('public')->delete($evidence->file_path);
            }
            $evidence->delete();
        }

        $incident->delete();

        return response()->json([
            'message' => 'Insiden berhasil dihapus.',
        ]);
    }

}
