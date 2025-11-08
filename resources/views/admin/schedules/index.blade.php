@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Daftar Jadwal Keberangkatan</h1>

    {{-- Tombol Tambah Jadwal --}}
    <a href="{{ route('schedules.create') }}" class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block">
        + Tambah Jadwal
    </a>

    {{-- Daftar jadwal --}}
    <table class="min-w-full border">
        <thead class="bg-gray-200">
            <tr>
                <th class="border px-3 py-2">Tujuan</th>
                <th class="border px-3 py-2">Tanggal</th>
                <th class="border px-3 py-2">Jam</th>
                <th class="border px-3 py-2">Kursi</th>
                <th class="border px-3 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($schedules as $schedule)
            <tr>
                <td class="border px-3 py-2">{{ $schedule->tujuan }}</td>
                <td class="border px-3 py-2">{{ $schedule->tanggal_berangkat }}</td>
                <td class="border px-3 py-2">{{ $schedule->jam_berangkat }}</td>
                <td class="border px-3 py-2">{{ $schedule->jumlah_kursi }}</td>
                <td class="border px-3 py-2">
                    <a href="{{ route('schedules.edit', $schedule->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                    <form action="{{ route('schedules.destroy', $schedule->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 text-white px-2 py-1 rounded" onclick="return confirm('Yakin hapus jadwal ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
