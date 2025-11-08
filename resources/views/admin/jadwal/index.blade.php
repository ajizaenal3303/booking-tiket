@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Daftar Jadwal Keberangkatan</h3>
    <a href="{{ route('admin.jadwal.create') }}" class="btn btn-success mb-3">Tambah Jadwal</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Tujuan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Kursi</th>
                <th>Tersedia</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($schedules as $s)
            <tr>
                <td>{{ $s->tujuan }}</td>
                <td>{{ $s->tanggal }}</td>
                <td>{{ $s->jam }}</td>
                <td>{{ $s->total_kursi }}</td>
                <td>{{ $s->kursi_tersedia }}</td>
                <td>
                    <a href="{{ route('admin.jadwal.edit', $s->id) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('admin.jadwal.delete', $s->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus jadwal ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
