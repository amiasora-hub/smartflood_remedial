<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','admin']);
    }

    public function index()
    {
        $locations = Location::latest()->paginate(10);
        return view('admin.lokasi.index', compact('locations'));
    }

    public function create()
    {
        return view('admin.lokasi.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);
        Location::create($data);
        return redirect()->route('admin.locations.index')->with('success','Lokasi ditambahkan.');
    }

    public function edit(Location $location)
    {
        return view('admin.lokasi.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);
        $location->update($data);
        return redirect()->route('admin.locations.index')->with('success','Lokasi diperbarui.');
    }

    public function destroy(Location $location)
    {
        $location->delete();
        return back()->with('success','Lokasi dihapus.');
    }
}
