@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold mb-6">Dashboard Admin</h1>

    <div class="grid grid-cols-3 gap-6 mt-6">
        {{-- Total Customer --}}
        <div class="bg-blue-600 text-white px-6 py-4 rounded shadow text-center">
            <div class="text-xl font-bold">Total Customer</div>
            <div class="text-2xl mt-2">{{ $totalCustomer }}</div>
        </div>

        {{-- Total Jadwal --}}
        <div class="bg-green-600 text-white px-6 py-4 rounded shadow text-center">
            <div class="text-xl font-bold">Total Jadwal</div>
            <div class="text-2xl mt-2">{{ $totalSchedule }}</div>
        </div>

        {{-- Total Tiket --}}
        <div class="bg-yellow-600 text-white px-6 py-4 rounded shadow text-center">
            <div class="text-xl font-bold">Total Tiket</div>
            <div class="text-2xl mt-2">{{ $totalTicket }}</div>
        </div>
    </div>
</div>
@endsection
