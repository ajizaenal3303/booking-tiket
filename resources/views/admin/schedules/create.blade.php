@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-xl font-bold mb-4">Tambah Jadwal Baru</h1>

    <form action="{{ route('schedules.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="block font-semibold">Tujuan</label>
            <input type="text" name="tujuan" class="border rounded w-full p-2" required>
        </div>
        <div class="mb-3">
            <label class="block font-semibold">Tanggal Berangkat</label>
            <input type="date" name="tanggal_berangkat" class="border rounded w-full p-2" required>
        </div>
        <div class="mb-3">
            <label class="block font-semibold">Jam Berangkat</label>
            <input type="time" name="jam_berangkat" class="border rounded w-full p-2" required>
        </div>
        <div class="mb-3">
            <label class="block font-semibold">Jumlah Kursi</label>
            <input type="number" name="jumlah_kursi" class="border rounded w-full p-2" required>
        </div>
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>
@endsection
