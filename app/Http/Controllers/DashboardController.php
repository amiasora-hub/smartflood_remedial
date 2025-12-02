<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\Location;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'admin') {
            // admin: ringkasan semua laporan dan lokasi
            $locationsCount = Location::count();
            $reportsCount = Report::count();
            $latestReports = Report::with('user','location')->latest()->limit(5)->get();
            return view('dashboard.admin', compact('locationsCount','reportsCount','latestReports'));
        } else {
            // user: hanya laporan miliknya
            $myReports = Report::where('user_id', $user->id)->with('location')->latest()->get();
            return view('dashboard.user', compact('myReports'));
        }
    }
}
