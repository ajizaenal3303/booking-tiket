@extends('layouts.app')

@section('content')
<h2 class="mb-4">Daftar Jadwal Keberangkatan</h2>

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Tujuan</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Kursi Tersedia</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($schedules as $item)
        <tr>
            <td>{{ $item->tujuan }}</td>
            <td>{{ $item->tanggal }}</td>
            <td>{{ $item->jam }}</td>
            <td>{{ $item->kursi_tersedia }}</td>
            <td>
                <a href="{{ route('customer.tiket.create', $item->id) }}" class="btn btn-sm btn-primary">Pesan</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
