@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Tambah Jadwal Baru</h1>

    {{-- Tampilkan pesan error --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form tambah jadwal --}}
    <form action="{{ route('admin.jadwal.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="tujuan" class="block text-gray-700 font-bold mb-2">Tujuan</label>
            <input type="text" name="tujuan" id="tujuan" 
                   value="{{ old('tujuan') }}" 
                   class="border rounded w-full px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="tanggal_berangkat" class="block text-gray-700 font-bold mb-2">Tanggal Berangkat</label>
            <input type="date" name="tanggal_berangkat" id="tanggal_berangkat" 
                   value="{{ old('tanggal_berangkat') }}" 
                   class="border rounded w-full px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="jam_berangkat" class="block text-gray-700 font-bold mb-2">Jam Berangkat</label>
            <input type="time" name="jam_berangkat" id="jam_berangkat" 
                   value="{{ old('jam_berangkat') }}" 
                   class="border rounded w-full px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="jumlah_kursi" class="block text-gray-700 font-bold mb-2">Jumlah Kursi</label>
            <input type="number" name="jumlah_kursi" id="jumlah_kursi" 
                   value="{{ old('jumlah_kursi') }}" 
                   class="border rounded w-full px-3 py-2" min="1" required>
        </div>

        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            Simpan Jadwal
        </button>
        <a href="{{ route('admin.jadwal.index') }}" class="ml-2 text-gray-700 hover:underline">Batal</a>
    </form>
</div>
@endsection
