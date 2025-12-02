@extends('layouts.main')
@section('title','Dashboard Saya')
@section('content')
  <h4>Laporan Saya</h4>
  <a href="{{ route('reports.create') }}" class="btn btn-primary mb-3">Buat Laporan</a>
  <div>
    @forelse($myReports as $rep)
      <div class="card mb-2 p-2">
        <div><strong>{{ $rep->location->name }}</strong> — {{ $rep->risk_status }} ({{ $rep->water_height }} cm)</div>
        <div class="text-muted small">{{ $rep->created_at->format('d M Y H:i') }}</div>
      </div>
    @empty
      <p>Belum ada laporan.</p>
    @endforelse
  </div>
@endsection
