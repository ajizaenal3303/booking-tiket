<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schedule;

class ScheduleController extends Controller
{
    // Menampilkan daftar jadwal
    public function index()
    {
        $schedules = Schedule::all();
        return view('admin.jadwal.index', compact('schedules'));
    }

    // Form tambah jadwal baru
    public function create()
    {
        return view('admin.jadwal.create');
    }

    // Simpan jadwal baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'tujuan' => 'required|string|max:255',
            'tanggal_berangkat' => 'required|date',
            'jam_berangkat' => 'required',
            'jumlah_kursi' => 'required|integer|min:1',
        ]);

        // Simpan ke database
        Schedule::create($request->all());

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    // Form edit jadwal
    public function edit($id)
    {
        $schedule = Schedule::findOrFail($id);
        return view('admin.jadwal.edit', compact('schedule'));
    }

    // Update jadwal
    public function update(Request $request, $id)
    {
        $request->validate([
            'tujuan' => 'required|string|max:255',
            'tanggal_berangkat' => 'required|date',
            'jam_berangkat' => 'required',
            'jumlah_kursi' => 'required|integer|min:1',
        ]);

        $schedule = Schedule::findOrFail($id);
        $schedule->update($request->all());

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui!');
    }

    // Hapus jadwal
    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil dihapus!');
    }
}
