<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident;
use App\Models\Evidence;

class EvidenceController extends Controller
{
    public function index(Incident $incident)
    {
        $data = $incident->evidences()
            ->latest()
            ->get()
            ->map(function ($e) {
                $e->download_url = $e->file_path ? asset('storage/' . $e->file_path) : null;
                return $e;
            });

        return response()->json(['data' => $data]);
    }

    public function store(Request $request, Incident $incident)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'description' => 'nullable|string',
            'file' => 'required|file|max:51200',
        ]);

        $path = $request->file('file')->store('evidences', 'public');

        $evidence = $incident->evidences()->create([
            'name' => $data['name'],
            'type' => $data['type'],
            'description' => $data['description'] ?? null,
            'file_path' => $path,
            'uploaded_by' => $request->user()->id,
        ]);

        $evidence->download_url = asset('storage/' . $evidence->file_path);

        return response()->json([
            'message' => 'Evidence berhasil ditambahkan',
            'data' => $evidence
        ], 201);
    }

}
