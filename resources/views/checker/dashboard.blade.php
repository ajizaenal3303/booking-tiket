@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white text-center rounded-top-4">
            <h4>Dashboard Checker</h4>
        </div>
        <div class="card-body">
            <h5 class="mb-4">Selamat Datang, {{ Auth::user()->name }} 👋</h5>

            <p class="text-muted">
                Di halaman ini, Anda dapat melakukan <strong>pengecekan penumpang</strong> berdasarkan tiket
                yang sudah dikonfirmasi oleh admin.
            </p>

            <hr>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body text-center">
                            <h5 class="card-title">Pengecekan Penumpang</h5>
                            <p class="text-muted">Periksa daftar penumpang berdasarkan jadwal keberangkatan.</p>
                            <a href="{{ route('checker.passenger.index') }}" class="btn btn-outline-primary btn-sm">Lihat Daftar Penumpang</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body text-center">
                            <h5 class="card-title">Surat Jalan</h5>
                            <p class="text-muted">Lihat dan verifikasi surat jalan keberangkatan yang diterbitkan oleh admin.</p>
                            <a href="{{ route('checker.suratjalan.index') }}" class="btn btn-outline-success btn-sm">Lihat Surat Jalan</a>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <div class="text-center mt-4">
                <a href="{{ route('logout') }}" class="btn btn-danger"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
