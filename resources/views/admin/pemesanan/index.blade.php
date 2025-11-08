@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Daftar Pemesanan Tiket</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Nama Customer</th>
                <th>Tujuan</th>
                <th>Kursi</th>
                <th>Status</th>
                <th>Bukti Pembayaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $o)
            <tr>
                <td>{{ $o->user->name }}</td>
                <td>{{ $o->schedule->tujuan }}</td>
                <td>{{ $o->seat_number }}</td>
                <td>{{ ucfirst($o->status) }}</td>
                <td>
                    <img src="{{ asset('storage/'.$o->payment_proof) }}" alt="bukti" width="100">
                </td>
                <td>
                    @if($o->status == 'pending')
                        <form action="{{ route('admin.pemesanan.konfirmasi', $o->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">Konfirmasi</button>
                        </form>
                    @else
                        <a href="{{ route('admin.surat.jalan', $o->id) }}" class="btn btn-primary btn-sm">Cetak Surat Jalan</a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
