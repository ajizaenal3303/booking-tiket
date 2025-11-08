@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5>Pemesanan Tiket - {{ $schedule->destination }}</h5>
        </div>
        <div class="card-body">
            <p><strong>Tanggal:</strong> {{ $schedule->departure_time }}</p>
            <p><strong>Harga:</strong> Rp {{ number_format($schedule->price, 0, ',', '.') }}</p>

            <form action="{{ route('customer.tiket.store') }}" method="POST">
                @csrf
                <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">

                <div class="mb-3">
                    <label class="form-label">Pilih Nomor Kursi</label>
                    <select name="seat_number" class="form-select" required>
                        <option value="">-- Pilih Kursi --</option>
                        @for($i=1; $i <= $schedule->available_seats; $i++)
                            @if(in_array($i, $bookedSeats))
                                <option value="{{ $i }}" disabled>{{ $i }} (Sudah dipesan)</option>
                            @else
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endif
                        @endfor
                    </select>
                </div>

                <button class="btn btn-primary" type="submit">Pesan Tiket</button>
            </form>
        </div>
    </div>
</div>
@endsection
