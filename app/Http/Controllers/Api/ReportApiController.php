<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\Location;
use Illuminate\Support\Facades\Storage;

class ReportApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->role === 'admin') {
            $reports = Report::with('user','location')->latest()->get();
        } else {
            $reports = Report::with('location')->where('user_id', $user->id)->latest()->get();
        }
        return response()->json($reports);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'location_id' => 'required|exists:locations,id',
            'water_height' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'evidence' => 'nullable|file|mimes:jpg,png,jpeg,pdf|max:5120'
        ]);

        $risk = Report::calculateRisk((int)$data['water_height']);
        $path = null;
        if ($request->hasFile('evidence')) {
            $path = $request->file('evidence')->store('reports', 'public');
        }

        $report = Report::create([
            'user_id' => $request->user()->id,
            'location_id' => $data['location_id'],
            'water_height' => $data['water_height'],
            'risk_status' => $risk,
            'description' => $data['description'] ?? null,
            'evidence_path' => $path
        ]);

        return response()->json($report, 201);
    }

    public function show(Report $report, Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'admin' && $report->user_id !== $user->id) abort(403);
        return response()->json($report->load('user','location'));
    }

    public function destroy(Report $report, Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'admin') return response()->json(['message'=>'Forbidden'], 403);
        if ($report->evidence_path) Storage::disk('public')->delete($report->evidence_path);
        $report->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
