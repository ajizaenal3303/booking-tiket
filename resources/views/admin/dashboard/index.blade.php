@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Dashboard Admin</h2>

    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white mb-3 shadow">
                <div class="card-body text-center">
                    <h4>{{ $totalCustomer }}</h4>
                    <p>Customer</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white mb-3 shadow">
                <div class="card-body text-center">
                    <h4>{{ $totalChecker }}</h4>
                    <p>Checker</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white mb-3 shadow">
                <div class="card-body text-center">
                    <h4>{{ $totalJadwal }}</h4>
                    <p>Jadwal Keberangkatan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark mb-3 shadow">
                <div class="card-body text-center">
                    <h4>{{ $totalTiket }}</h4>
                    <p>Total Tiket</p>
                </div>
            </div>
        </div>
    </div>

    <h5 class="mt-4 mb-3">Status Pemesanan Tiket</h5>
    <div class="row">
        <div class="col-md-6">
            <div class="card bg-danger text-white shadow">
                <div class="card-body text-center">
                    <h4>{{ $tiketPending }}</h4>
                    <p>Tiket Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-success text-white shadow">
                <div class="card-body text-center">
                    <h4>{{ $tiketConfirm }}</h4>
                    <p>Tiket Dikonfirmasi</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5 text-center">
        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-primary m-2">Kelola Jadwal</a>
        <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-outline-success m-2">Lihat Pemesanan</a>
    </div>
</div>
@endsection
