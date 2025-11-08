<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Schedule;

class CheckerController extends Controller
{
    // Halaman daftar penumpang
    public function index()
    {
        // Ambil tiket yang sudah dikonfirmasi
        $tickets = Ticket::with(['user', 'schedule'])
            ->where('status', 'confirmed')
            ->orderBy('schedule_id')
            ->get();

        return view('checker.passenger', compact('tickets'));
    }

    // Halaman surat jalan
    public function suratjalan()
    {
        // Ambil jadwal keberangkatan yang sudah dikonfirmasi
        $schedules = Schedule::where('is_departed', false)
            ->orderBy('departure_time', 'asc')
            ->get();

        return view('checker.suratjalan', compact('schedules'));
    }

    // Konfirmasi penumpang hadir
    public function confirmPassenger($id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->status = 'checked';
        $ticket->save();

        return redirect()->back()->with('success', 'Penumpang telah dikonfirmasi hadir.');
    }
}
