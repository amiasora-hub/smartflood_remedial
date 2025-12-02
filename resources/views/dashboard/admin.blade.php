@extends('layouts.main')
@section('title','Dashboard Admin')
@section('content')
<div class="row">
  <div class="col-md-6">
    <div class="card p-3">
      <h5>Total Lokasi</h5>
      <p class="fs-3">{{ $locationsCount }}</p>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card p-3">
      <h5>Total Laporan</h5>
      <p class="fs-3">{{ $reportsCount }}</p>
    </div>
  </div>
</div>

<div class="mt-4">
  <h5>Latest Reports</h5>
  <table class="table">
    <thead><tr><th>#</th><th>User</th><th>Lokasi</th><th>Ketinggian</th><th>Risk</th></tr></thead>
    <tbody>
      @foreach($latestReports as $r)
        <tr>
          <td>{{ $r->id }}</td>
          <td>{{ $r->user->name }}</td>
          <td>{{ $r->location->name }}</td>
          <td>{{ $r->water_height }} cm</td>
          <td>{{ $r->risk_status }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
