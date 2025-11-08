<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Schedule;
use App\Models\Ticket;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalCustomer = User::where('role', 'customer')->count();
        $totalChecker  = User::where('role', 'checker')->count();
        $totalJadwal   = Schedule::count();
        $totalTiket    = Ticket::count();
        $tiketPending  = Ticket::where('status', 'pending')->count();
        $tiketConfirm  = Ticket::where('status', 'confirmed')->count();

        return view('admin.dashboard.index', compact(
            'totalCustomer', 'totalChecker', 'totalJadwal',
            'totalTiket', 'tiketPending', 'tiketConfirm'
        ));
    }
}
