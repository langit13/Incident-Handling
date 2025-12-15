<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Investigation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InvestigationController extends Controller
{
    public function index(Request $request)
    {
        // ambil investigasi + incident terkait
        $query = Investigation::with('incident')->latest();

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        // kalau pakai ?per_page=1000 → paginate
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

        // fallback: tanpa pagination
        $investigations = $query->get();

        return response()->json([
            'data' => $investigations,
        ]);
    }

    public function store(Request $request)
    {
        Log::info('DEBUG STORE INVESTIGATION', [
            'payload' => $request->all(),
            'incident_ids_in_db' => Incident::pluck('id')->all(),
        ]);

        $validated = $request->validate([
            'incident_id'      => 'required|integer|exists:incidents,id',
            'title'            => 'required|string|max:255',
            'priority'         => 'required|in:high,medium,low',
            'status'           => 'nullable|in:active,pending,completed',
            'investigator'     => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'initial_evidence' => 'nullable|string',
            'start_date'       => 'nullable|date',
            'expected_end_date'=> 'nullable|date',
            'progress' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        // default status kalau kosong
        if (empty($validated['status'])) {
            $validated['status'] = 'active';
        }

        $investigation = Investigation::create($validated)->load('incident');

        return response()->json([
            'data' => $investigation,
        ], 201);
    }

    public function update(Request $request, Investigation $investigation)
    {
        $validated = $request->validate([
            'incident_id'      => 'required|integer|exists:incidents,id',
            'title'            => 'required|string|max:255',
            'priority'         => 'required|in:high,medium,low',
            'status'           => 'nullable|in:active,pending,completed',
            'investigator'     => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'initial_evidence' => 'nullable|string',
            'start_date'       => 'nullable|date',
            'expected_end_date'=> 'nullable|date',
            'progress' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        $investigation->update($validated);

        return response()->json([
            'data' => $investigation->load('incident'),
        ]);
    }
}
