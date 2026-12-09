<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanRuangan;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class PeminjamanRuanganController extends Controller
{
    public function index()
    {
        $peminjaman = PeminjamanRuangan::with('ruangan')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('ruangan.pengunjung.peminjaman', compact('peminjaman'));
    }

    public function create(Ruangan $ruangan)
    {
        return view('ruangan.pengunjung.pinjam', compact('ruangan'));
    }

    public function store(Request $request, Ruangan $ruangan)
    {
        $validated = $request->validate([
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:now'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
            'tujuan' => ['required', 'string', 'max:255'],
        ], [
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh berada di masa lalu.',
            'tanggal_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai.',
            'tujuan.required' => 'Tujuan peminjaman wajib diisi.',
        ]);

        $bentrok = PeminjamanRuangan::where('ruangan_id', $ruangan->id_ruangan)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->where('tanggal_mulai', '<', $validated['tanggal_selesai'])
            ->where('tanggal_selesai', '>', $validated['tanggal_mulai'])
            ->exists();

        if ($bentrok) {
            return back()->withInput()->withErrors([
                'tanggal_mulai' => 'Fasilitas sudah dipinjam atau memiliki jadwal pada rentang waktu tersebut.',
            ]);
        }

        PeminjamanRuangan::create([
            'user_id' => auth()->id(),
            'ruangan_id' => $ruangan->id_ruangan,
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'tujuan' => $validated['tujuan'],
            'status' => 'menunggu',
        ]);

        return redirect()->route('peminjaman-ruangan.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    public function cancel(PeminjamanRuangan $peminjaman)
    {
        if ($peminjaman->user_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($peminjaman->status, ['menunggu', 'disetujui'], true)) {
            return back()->with('error', 'Peminjaman ini tidak dapat dibatalkan.');
        }

        $peminjaman->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Peminjaman berhasil dibatalkan.');
    }
}
