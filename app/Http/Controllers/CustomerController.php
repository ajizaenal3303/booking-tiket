<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    // ✅ Halaman utama pemesanan tiket
    public function index()
    {
        $schedules = Schedule::where('is_active', true)
            ->where('is_departed', false)
            ->orderBy('departure_time', 'asc')
            ->get();

        return view('customer.tiket', compact('schedules'));
    }

    // ✅ Form pemesanan tiket berdasarkan jadwal
    public function pesan($id)
    {
        $schedule = Schedule::findOrFail($id);
        $bookedSeats = Ticket::where('schedule_id', $id)->pluck('seat_number')->toArray();

        return view('customer.pesan', compact('schedule', 'bookedSeats'));
    }

    // ✅ Simpan pesanan
    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'seat_number' => 'required|string',
        ]);

        // Cek kursi sudah diambil atau belum
        $exists = Ticket::where('schedule_id', $request->schedule_id)
            ->where('seat_number', $request->seat_number)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Kursi sudah dipesan, silakan pilih kursi lain.');
        }

        Ticket::create([
            'user_id' => Auth::id(),
            'schedule_id' => $request->schedule_id,
            'seat_number' => $request->seat_number,
            'status' => 'pending',
        ]);

        return redirect()->route('customer.tiket.index')->with('success', 'Pemesanan berhasil! Silakan upload bukti pembayaran.');
    }

    // ✅ Upload bukti pembayaran
    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $ticket = Ticket::findOrFail($id);

        if ($ticket->user_id != Auth::id()) {
            abort(403);
        }

        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $path = $file->store('payments', 'public');
            $ticket->payment_proof = $path;
            $ticket->save();
        }

        return back()->with('success', 'Bukti pembayaran berhasil diunggah.');
    }
}
