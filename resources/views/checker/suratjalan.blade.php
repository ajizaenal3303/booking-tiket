@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Daftar Surat Jalan</h5>
        </div>
        <div class="card-body">
            @if($schedules->isEmpty())
                <p class="text-muted">Belum ada surat jalan aktif.</p>
            @else
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>No</th>
                            <th>Tujuan</th>
                            <th>Tanggal Keberangkatan</th>
                            <th>Supir</th>
                            <th>Mobil</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($schedules as $key => $schedule)
                        <tr>
                            <td class="text-center">{{ $key + 1 }}</td>
                            <td>{{ $schedule->destination }}</td>
                            <td>{{ $schedule->departure_time }}</td>
                            <td>{{ $schedule->driver_name ?? '-' }}</td>
                            <td>{{ $schedule->vehicle_number ?? '-' }}</td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-outline-success">Lihat Surat Jalan</a>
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
