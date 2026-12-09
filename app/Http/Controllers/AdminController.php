<?php

namespace App\Http\Controllers;

use App\Models\Jurnal;
use App\Models\Mood;
use App\Models\Quote;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalJurnal = Jurnal::count();
        $totalTugas = Tugas::count();
        $totalQuotes = Quote::count();

        $moodStats = Mood::withCount('jurnal')->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalJurnal',
            'totalTugas',
            'totalQuotes',
            'moodStats'
        ));
    }

    // CRUD MASTER MOODS
    public function moodsIndex()
    {
        $moods = Mood::withCount('jurnal')->get();
        return view('admin.moods.index', compact('moods'));
    }

    public function moodsStore(Request $request)
    {
        $validated = $request->validate([
            'nama_mood' => ['required', 'string', 'max:50'],
            'emoji' => ['required', 'string', 'max:20'],
        ]);

        Mood::create($validated);

        return back()->with('success', 'Master Mood berhasil ditambahkan!');
    }

    public function moodsDestroy($id)
    {
        Mood::findOrFail($id)->delete();
        return back()->with('success', 'Master Mood berhasil dihapus!');
    }
}
