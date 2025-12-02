@extends('layouts.main')
@section('title','Daftar Laporan')
@section('content')
  <h4>Daftar Laporan</h4>
  <table class="table">
    <thead><tr><th>#</th><th>Lokasi</th><th>Pengirim</th><th>Height</th><th>Risk</th><th>Aksi</th></tr></thead>
    <tbody>
      @foreach($reports as $r)
      <tr>
        <td>{{ $r->id }}</td>
        <td>{{ $r->location->name }}</td>
        <td>{{ $r->user->name ?? '—' }}</td>
        <td>{{ $r->water_height }} cm</td>
        <td>{{ $r->risk_status }}</td>
        <td>
          <a href="{{ route('reports.show', $r) }}" class="btn btn-sm btn-info">Detail</a>
          <form method="POST" action="{{ route('reports.destroy', $r) }}" class="d-inline" onsubmit="return confirm('Hapus?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  {{ $reports->links() }}
@endsection
