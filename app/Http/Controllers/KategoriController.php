<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount(['tugas', 'acara']) //menghitung jumlah data relasi
            ->where('user_id', Auth::id())
            ->get();

        return view('user.kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'warna_label' => ['required', 'string', 'max:20'],
        ]);

        Kategori::create([
            'user_id' => Auth::id(),
            'nama_kategori' => $validated['nama_kategori'],
            'warna_label' => $validated['warna_label'],
        ]);

        return back()->with('success', 'Kategori kustom berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $kategori = Kategori::where('user_id', Auth::id())->findOrFail($id);
        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
