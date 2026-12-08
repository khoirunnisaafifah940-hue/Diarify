<?php

namespace App\Http\Controllers;

use App\Models\Acara;
use App\Models\Jurnal;
use App\Models\Mood;
use App\Models\Notifikasi;
use App\Models\Quote;
use App\Models\Tugas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $tugasMendatang = Tugas::with(['kategori', 'subTugas'])
            ->where('user_id', $userId)
            ->where('status', 'belum')
            ->orderBy('deadline', 'asc')
            ->take(4)
            ->get();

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

        $quote = Quote::where('status', 'aktif')->inRandomOrder()->first();

        return view('user.dashboard', compact(
            'tugasMendatang',
            'acaraHariIni',
            'jurnalTerbaru',
            'notifikasi',
            'unreadCount',
            'moodStats',
            'quote'
        ));
    }

    public function bacaNotifikasi($id)
    {
        Notifikasi::where('user_id', Auth::id())->where('id', $id)->update(['is_read' => true]);
        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }
}
