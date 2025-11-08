<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;      // untuk menghitung customer
use App\Models\Schedule;  // untuk menghitung jadwal
use App\Models\Ticket;    // untuk menghitung tiket

class AdminController extends Controller
{
    public function dashboard()
    {
        // Contoh menghitung total customer
        $totalCustomer = User::where('role', 'customer')->count();

        // Contoh menghitung total jadwal
        $totalSchedule = Schedule::count();

        // Contoh menghitung total tiket
        $totalTicket = Ticket::count();

        return view('admin.dashboard', compact('totalCustomer', 'totalSchedule', 'totalTicket'));
    }
}
