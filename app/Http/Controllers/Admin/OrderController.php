<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Schedule;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Menampilkan semua pemesanan customer
    public function index()
    {
        $orders = Ticket::with(['user', 'schedule'])->orderBy('created_at', 'desc')->get();
        return view('admin.pemesanan.index', compact('orders'));
    }

    // Konfirmasi pembayaran
    public function konfirmasi($id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->status = 'confirmed';
        $ticket->save();

        return redirect()->back()->with('success', 'Pemesanan telah dikonfirmasi.');
    }

    // Surat jalan
    public function suratJalan($id)
    {
        $ticket = Ticket::with(['user', 'schedule'])->findOrFail($id);
        return view('admin.pemesanan.surat_jalan', compact('ticket'));
    }
}
