<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    // Menampilkan daftar jadwal keberangkatan
    public function index()
    {
        $schedules = Schedule::where('kursi_tersedia', '>', 0)->get();
        return view('customer.tiket.index', compact('schedules'));
    }

    // Form pemesanan
    public function create($id)
    {
        $schedule = Schedule::findOrFail($id);
        $bookedSeats = Ticket::where('schedule_id', $id)->pluck('seat_number')->toArray();
        return view('customer.tiket.create', compact('schedule', 'bookedSeats'));
    }

    // Simpan pemesanan
    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'seat_number' => 'required',
            'payment_proof' => 'required|image|max:2048',
        ]);

        // Simpan file bukti pembayaran
        $path = $request->file('payment_proof')->store('bukti_pembayaran', 'public');

        // Simpan data tiket
        Ticket::create([
            'user_id' => Auth::id(),
            'schedule_id' => $request->schedule_id,
            'seat_number' => $request->seat_number,
            'payment_proof' => $path,
            'status' => 'pending',
        ]);

        // Kurangi kursi tersedia di jadwal
        $schedule = Schedule::find($request->schedule_id);
        $schedule->decrement('kursi_tersedia');

        return redirect()->route('customer.tiket.index')->with('success', 'Pemesanan berhasil, menunggu konfirmasi admin.');
    }
}
