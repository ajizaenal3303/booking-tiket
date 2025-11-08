@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Daftar Penumpang Dikonfirmasi</h5>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($tickets->isEmpty())
                <p class="text-muted">Belum ada penumpang yang dikonfirmasi.</p>
            @else
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Penumpang</th>
                            <th>Tujuan</th>
                            <th>Tanggal</th>
                            <th>Kursi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tickets as $key => $ticket)
                        <tr>
                            <td class="text-center">{{ $key + 1 }}</td>
                            <td>{{ $ticket->user->name }}</td>
                            <td>{{ $ticket->schedule->destination ?? '-' }}</td>
                            <td>{{ $ticket->schedule->departure_time ?? '-' }}</td>
                            <td class="text-center">{{ $ticket->seat_number }}</td>
                            <td class="text-center">
                                @if($ticket->status == 'confirmed')
                                    <span class="badge bg-success">Terkonfirmasi</span>
                                @elseif($ticket->status == 'checked')
                                    <span class="badge bg-info">Sudah Diperiksa</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($ticket->status == 'confirmed')
                                <form action="{{ route('checker.passenger.confirm', $ticket->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-primary">Konfirmasi Hadir</button>
                                </form>
                                @else
                                    <span class="text-muted">✔ Sudah Diperiksa</span>
                                @endif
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
