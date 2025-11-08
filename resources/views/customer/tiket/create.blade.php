@extends('layouts.app')

@section('content')
<h2 class="mb-4">Pemesanan Tiket - {{ $schedule->tujuan }}</h2>

<form action="{{ route('customer.tiket.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">

    <div class="mb-3">
        <label for="seat_number" class="form-label">Pilih Nomor Kursi</label>
        <select name="seat_number" class="form-select" required>
            @for ($i = 1; $i <= $schedule->total_kursi; $i++)
                <option value="{{ $i }}" 
                    {{ in_array($i, $bookedSeats) ? 'disabled' : '' }}>
                    Kursi {{ $i }} {{ in_array($i, $bookedSeats) ? '(Sudah Dipesan)' : '' }}
                </option>
            @endfor
        </select>
    </div>

    <div class="mb-3">
        <label for="payment_proof" class="form-label">Upload Bukti Pembayaran</label>
        <input type="file" name="payment_proof" class="form-control" accept="image/*" required>
    </div>

    <button type="submit" class="btn btn-success">Kirim Pemesanan</button>
</form>
@endsection
