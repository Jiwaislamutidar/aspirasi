<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    // Menampilkan halaman utama + data statistik & laporan terbaru
    public function index()
    {
        $totalPengaduan = Pengaduan::count();
        $diprosesCount  = Pengaduan::where('status', 'diproses')->count();
        $selesaiCount   = Pengaduan::where('status', 'selesai')->count();

        // Ambil 6 laporan terbaru
        $laporans = Pengaduan::latest()->take(6)->get();

        return view('welcome', compact('totalPengaduan', 'diprosesCount', 'selesaiCount', 'laporans'));
    }

    // Menyimpan data pengaduan dari form ke database
    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'kategori'  => 'required|string',
            'lokasi'    => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pengaduan-foto', 'public');
        }

        Pengaduan::create([
            'judul'     => $request->judul,
            'kategori'  => $request->kategori,
            'lokasi'    => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'foto'      => $fotoPath,
            'is_anonim' => $request->has('is_anonim') ? true : false,
            'status'    => 'pending',
        ]);

        return redirect()->back()->with('success', 'Aspirasi / Pengaduan Anda berhasil dikirim!');
    }
}