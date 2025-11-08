@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Surat Jalan Keberangkatan</h3>
    <div class="card p-3">
        <p><strong>Nama Customer:</strong> {{ $ticket->user->name }}</p>
        <p><strong>Tujuan:</strong> {{ $ticket->schedule->tujuan }}</p>
        <p><strong>Tanggal:</strong> {{ $ticket->schedule->tanggal }}</p>
        <p><strong>Jam:</strong> {{ $ticket->schedule->jam }}</p>
        <p><strong>Kursi:</strong> {{ $ticket->seat_number }}</p>
        <p><strong>Status:</strong> {{ ucfirst($ticket->status) }}</p>
    </div>
    <button class="btn btn-secondary mt-3" onclick="window.print()">🖨 Cetak Surat Jalan</button>
</div>
@endsection
