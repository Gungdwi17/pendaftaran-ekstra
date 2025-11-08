<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PendaftarEkstra;
use Illuminate\Support\Facades\Auth;

class EkstraController extends Controller
{
    /**
     * Dashboard Guru - Tampilkan semua pendaftaran
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        
        $query = PendaftarEkstra::with('user')->orderBy('created_at', 'desc');
        
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        $pendaftaran = $query->paginate(15);
        
        return view('guru.dashboard', compact('pendaftaran', 'status'));
    }

    /**
     * Verifikasi pendaftaran (terima)
     */
    public function verifikasi($id)
    {
        $pendaftaran = PendaftarEkstra::findOrFail($id);
        $pendaftaran->update([
            'status' => 'terverifikasi'
        ]);

        return redirect()->back()->with('success', 'Pendaftaran berhasil diverifikasi!');
    }

    /**
     * Tolak pendaftaran
     */
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan_guru' => 'required|string'
        ]);

        $pendaftaran = PendaftarEkstra::findOrFail($id);
        $pendaftaran->update([
            'status' => 'ditolak',
            'catatan_guru' => $request->catatan_guru
        ]);

        return redirect()->back()->with('success', 'Pendaftaran berhasil ditolak!');
    }

    /**
     * Dashboard Siswa - Tampilkan form pendaftaran dan riwayat
     */
    public function dashboardSiswa()
    {
        $user = Auth::user();
        $pendaftaran = PendaftarEkstra::where('user_id', $user->id)
                                      ->orderBy('created_at', 'desc')
                                      ->get();
        
        return view('siswa.dashboard', compact('pendaftaran'));
    }

    /**
     * Store pendaftaran dari siswa
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'ekstrakurikuler' => 'required|string',
            'alasan' => 'nullable|string'
        ]);

        PendaftarEkstra::create([
            'user_id' => $user->id,
            'nama' => $user->name,
            'kelas' => $user->kelas,
            'ekstrakurikuler' => $request->ekstrakurikuler,
            'alasan' => $request->alasan,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Pendaftaran ekstrakurikuler berhasil diajukan!');
    }

    /**
     * Hapus pendaftaran (hanya untuk guru)
     */
    public function destroy($id)
    {
        $pendaftaran = PendaftarEkstra::findOrFail($id);
        $pendaftaran->delete();

        return redirect()->back()->with('success', 'Pendaftaran berhasil dihapus!');
    }
}
