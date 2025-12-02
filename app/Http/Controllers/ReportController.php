<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\Location;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'admin') {
            $reports = Report::with('user','location')->latest()->paginate(10);
        } else {
            $reports = Report::with('location')->where('user_id', $user->id)->latest()->paginate(10);
        }
        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        $locations = Location::all();
        return view('reports.create', compact('locations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'location_id' => 'required|exists:locations,id',
            'water_height' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'evidence' => 'nullable|file|mimes:jpg,png,jpeg,pdf|max:5120'
        ]);

        // hitung risk
        $risk = \App\Models\Report::calculateRisk((int)$data['water_height']);

        $path = null;
        if ($request->hasFile('evidence')) {
            $path = $request->file('evidence')->store('reports', 'public');
        }

        Report::create([
            'user_id' => auth()->id(),
            'location_id' => $data['location_id'],
            'water_height' => $data['water_height'],
            'risk_status' => $risk,
            'description' => $data['description'] ?? null,
            'evidence_path' => $path
        ]);

        return redirect()->route('reports.index')->with('success','Laporan terkirim.');
    }

    public function destroy(Report $report)
    {
        $user = auth()->user();
        if ($user->role !== 'admin' && $report->user_id !== $user->id) {
            abort(403);
        }
        if ($report->evidence_path) {
            Storage::disk('public')->delete($report->evidence_path);
        }
        $report->delete();
        return back()->with('success','Laporan dihapus.');
    }

    public function show(Report $report)
    {
        $user = auth()->user();
        if ($user->role !== 'admin' && $report->user_id !== $user->id) abort(403);
        return view('reports.show', compact('report'));
    }
}
