<?php

namespace App\Http\Controllers;

use App\Models\Acara;
use App\Models\AsesmenWellbeing;
use App\Models\Jurnal;
use App\Models\Mood;
use App\Models\Notifikasi;
use App\Models\Tugas;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $tugasMendatang = Tugas::with(['kategori', 'subTugas', 'tugasSekolah.guru'])
            ->where('user_id', $userId)
            ->where('status', 'belum')
            ->orderByRaw("CASE WHEN sumber_tugas = 'guru' THEN 0 ELSE 1 END ASC")
            ->orderBy('deadline', 'asc')
            ->take(5)
            ->get();

        $tugasGuruAktif = Tugas::where('user_id', $userId)
            ->where('sumber_tugas', 'guru')
            ->where('status', 'belum')
            ->count();

        $tugasPribadiAktif = Tugas::where('user_id', $userId)
            ->where('sumber_tugas', 'pribadi')
            ->where('status', 'belum')
            ->count();

        $acaraHariIni = Acara::with('kategori')
            ->where('user_id', $userId)
            ->whereDate('waktu_mulai', '>=', today())
            ->orderBy('waktu_mulai', 'asc')
            ->take(4)
            ->get();

        $jurnalTerbaru = Jurnal::with('mood')
            ->where('user_id', $userId)
            ->orderBy('tanggal', 'desc')
            ->take(3)
            ->get();

        $notifikasi = Notifikasi::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $unreadCount = Notifikasi::where('user_id', $userId)->where('is_read', false)->count();

        $moodStats = Mood::withCount(['jurnal' => function ($q) use ($userId) {
            $q->where('user_id', $userId);
        }])->get();

        $latestAsesmen = AsesmenWellbeing::with('mood')
            ->where('user_id', $userId)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->first();

        return view('user.dashboard', compact(
            'tugasMendatang',
            'tugasGuruAktif',
            'tugasPribadiAktif',
            'acaraHariIni',
            'jurnalTerbaru',
            'notifikasi',
            'unreadCount',
            'moodStats',
            'latestAsesmen'
        ));
    }

    public function bacaNotifikasi($id)
    {
        Notifikasi::where('user_id', Auth::id())->where('id', $id)->update(['is_read' => true]);
        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }
}
