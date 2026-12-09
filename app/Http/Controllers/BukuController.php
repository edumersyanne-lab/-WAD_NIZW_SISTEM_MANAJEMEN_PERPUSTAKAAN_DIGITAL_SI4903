<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    // Katalog: daftar buku + pencarian (admin & petugas)
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $buku = Buku::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama', 'like', "%{$q}%")
                        ->orWhere('kode', 'like', "%{$q}%")
                        ->orWhere('penerbit', 'like', "%{$q}%")
                        ->orWhere('kategori', 'like', "%{$q}%");
                });
            })
            ->orderBy('kode')
            ->get();

        return view('buku.index', compact('buku', 'q'));
    }

    // Detail satu buku (admin & petugas)
    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }

    // ---- khusus admin ----

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        Buku::create($this->validated($request));

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $buku->update($this->validated($request, $buku));

        return redirect()->route('buku.show', $buku)->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }

    private function validated(Request $request, ?Buku $buku = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('buku', 'kode')->ignore($buku?->id)],
            'nama' => ['required', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'tahun' => ['required', 'integer', 'min:1000', 'max:' . date('Y')],
            'kategori' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['Tersedia', 'Dipinjam'])],
        ], [
            'kode.required' => 'Kode buku wajib diisi.',
            'kode.unique' => 'Kode buku sudah dipakai.',
            'nama.required' => 'Nama buku wajib diisi.',
            'penerbit.required' => 'Penerbit wajib diisi.',
            'tahun.required' => 'Tahun terbit wajib diisi.',
            'tahun.integer' => 'Tahun terbit harus berupa angka.',
            'tahun.min' => 'Tahun terbit tidak valid.',
            'tahun.max' => 'Tahun terbit tidak boleh melebihi tahun ini.',
            'kategori.required' => 'Kategori wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus Tersedia atau Dipinjam.',
        ]);
    }
}
