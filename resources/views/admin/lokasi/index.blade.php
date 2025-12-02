@extends('layouts.main')
@section('title','Manajemen Lokasi')
@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Daftar Lokasi Sensor</h4>
    <a href="{{ route('admin.locations.create') }}" class="btn btn-success">Tambah Lokasi</a>
  </div>

  <table class="table">
    <thead><tr><th>#</th><th>Nama</th><th>Kecamatan</th><th>Aksi</th></tr></thead>
    <tbody>
      @foreach($locations as $loc)
        <tr>
          <td>{{ $loc->id }}</td>
          <td>{{ $loc->name }}</td>
          <td>{{ $loc->district }}</td>
          <td>
            <a href="{{ route('locations.edit', $loc) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('locations.destroy', $loc) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>

  {{ $locations->links() }}
@endsection
