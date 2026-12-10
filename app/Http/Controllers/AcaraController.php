<?php

namespace App\Http\Controllers;

use App\Models\Acara;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AcaraController extends Controller
{
    public function index()
    {
        $userId = Auth::id(); //mastiin pengguna ini login
        $acaras = Acara::with('kategori')
            ->where('user_id', $userId)
            ->orderBy('waktu_mulai', 'asc')
            ->get();

        $kategoris = Kategori::where('user_id', $userId)->get();

        return view('user.acara.index', compact('acaras', 'kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_acara' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'waktu_mulai' => ['required', 'date'],
            'waktu_selesai' => ['required', 'date', 'after_or_equal:waktu_mulai'],
        ]);

        Acara::create([
            'user_id' => Auth::id(),
            'kategori_id' => $validated['kategori_id'],
            'nama_acara' => $validated['nama_acara'],
            'lokasi' => $validated['lokasi'] ?? '-',
            'waktu_mulai' => $validated['waktu_mulai'],
            'waktu_selesai' => $validated['waktu_selesai'],
        ]);

        return redirect()->route('user.acara.index')->with('success', 'Jadwal acara & pengingat berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $acara = Acara::where('user_id', Auth::id())->findOrFail($id);
        $acara->delete();

        return back()->with('success', 'Jadwal acara dihapus.');
    }
}
