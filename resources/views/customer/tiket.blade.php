@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5>Daftar Jadwal Keberangkatan</h5>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @elseif(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($schedules->isEmpty())
                <p class="text-muted">Belum ada jadwal tersedia.</p>
            @else
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tujuan</th>
                            <th>Tanggal & Jam</th>
                            <th>Harga</th>
                            <th>Kursi Tersedia</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($schedules as $schedule)
                        <tr>
                            <td>{{ $schedule->destination }}</td>
                            <td>{{ $schedule->departure_time }}</td>
                            <td>Rp {{ number_format($schedule->price, 0, ',', '.') }}</td>
                            <td>{{ $schedule->available_seats }}</td>
                            <td>
                                <a href="{{ route('customer.tiket.pesan', $schedule->id) }}" class="btn btn-sm btn-success">Pesan</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
