@extends('layouts.main')
@section('title','Buat Laporan')
@section('content')
  <h4>Buat Laporan Banjir</h4>
  <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
      <label>Lokasi</label>
      <select name="location_id" class="form-control" required>
        <option value="">-- pilih --</option>
        @foreach($locations as $loc)
          <option value="{{ $loc->id }}">{{ $loc->name }} ({{ $loc->district }})</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label>Ketinggian Air (cm)</label>
      <input type="number" name="water_height" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Deskripsi</label>
      <textarea name="description" class="form-control"></textarea>
    </div>
    <div class="mb-3">
      <label>Upload Bukti (jpg/png/pdf, max 5MB)</label>
      <input type="file" name="evidence" class="form-control">
    </div>
    <button class="btn btn-primary">Kirim</button>
  </form>
@endsection
