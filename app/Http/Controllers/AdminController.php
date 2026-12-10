<?php

namespace App\Http\Controllers;

use App\Models\AsesmenWellbeing;
use App\Models\Jurnal;
use App\Models\Kategori;
use App\Models\Mood;
use App\Models\Notifikasi;
use App\Models\PertanyaanAsesmen;
use App\Models\SubTugas;
use App\Models\Tugas;
use App\Models\TugasSekolah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalSiswa = User::where('role', 'user')->count();
        $totalJurnal = Jurnal::count();
        $totalTugasSekolah = TugasSekolah::count();
        $totalTugasSiswa = Tugas::where('sumber_tugas', 'guru')->count();
        $tugasGuruSelesai = Tugas::where('sumber_tugas', 'guru')->where('status', 'selesai')->count();

        $totalAsesmen = AsesmenWellbeing::count();
        $avgWho5 = $totalAsesmen > 0 ? (int) round(AsesmenWellbeing::avg('skor_who5')) : 0;

        $siswaPerluPerhatian = AsesmenWellbeing::with(['user', 'mood'])
            ->whereIn('tingkat_wellbeing', ['Perlu Perhatian', 'Rentan'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $tugasSekolahTerbaru = TugasSekolah::withCount([
            'tugasSiswa as total_ditugaskan',
            'tugasSiswa as total_selesai' => fn ($q) => $q->where('status', 'selesai'),
        ])
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $moodStats = Mood::withCount(['jurnal', 'asesmenWellbeing'])->get();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalJurnal',
            'totalTugasSekolah',
            'totalTugasSiswa',
            'tugasGuruSelesai',
            'totalAsesmen',
            'avgWho5',
            'siswaPerluPerhatian',
            'tugasSekolahTerbaru',
            'moodStats'
        ));
    }

    // KELOLA TUGAS SEKOLAH (GURU -> SISWA)
    public function tugasIndex()
    {
        $tugasSekolahList = TugasSekolah::with('guru')
            ->withCount([
                'tugasSiswa as total_ditugaskan',
                'tugasSiswa as total_selesai' => fn ($q) => $q->where('status', 'selesai'),
            ])
            ->orderBy('deadline', 'asc')
            ->get();

        $siswaList = User::where('role', 'user')->orderBy('name')->get();

        return view('admin.tugas.index', compact('tugasSekolahList', 'siswaList'));
    }

    public function tugasStore(Request $request)
    {
        $validated = $request->validate([
            'judul_tugas' => ['required', 'string', 'max:255'],
            'mata_pelajaran' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'deadline' => ['required', 'date'],
            'target_siswa' => ['required', 'in:semua,tertentu'],
            'siswa_ids' => ['nullable', 'array'],
            'siswa_ids.*' => ['exists:users,id'],
            'sub_tugas' => ['nullable', 'array'],
            'sub_tugas.*' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['target_siswa'] === 'tertentu' && empty($validated['siswa_ids'])) {
            return back()->withInput()->withErrors(['siswa_ids' => 'Pilih minimal satu siswa jika target adalah siswa tertentu.']);
        }

        $subList = collect($validated['sub_tugas'] ?? [])
            ->map(fn ($s) => trim((string) $s))
            ->filter()
            ->values()
            ->all();

        $targetStudents = $validated['target_siswa'] === 'semua'
            ? User::where('role', 'user')->get()
            : User::where('role', 'user')->whereIn('id', $validated['siswa_ids'])->get();

        if ($targetStudents->isEmpty()) {
            return back()->withInput()->withErrors(['target_siswa' => 'Belum ada akun siswa yang terdaftar untuk menerima tugas ini.']);
        }

        DB::transaction(function () use ($validated, $subList, $targetStudents) {
            $master = TugasSekolah::create([
                'guru_id' => Auth::id(),
                'judul_tugas' => $validated['judul_tugas'],
                'mata_pelajaran' => $validated['mata_pelajaran'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'deadline' => $validated['deadline'],
                'target_siswa' => $validated['target_siswa'],
                'rincian_sub_tugas' => $subList,
            ]);

            foreach ($targetStudents as $siswa) {
                $kategori = Kategori::firstOrCreate(
                    ['user_id' => $siswa->id, 'nama_kategori' => 'Sekolah'],
                    ['warna_label' => '#7A1C1C']
                );

                $tugas = Tugas::create([
                    'user_id' => $siswa->id,
                    'kategori_id' => $kategori->id,
                    'tugas_sekolah_id' => $master->id,
                    'sumber_tugas' => 'guru',
                    'mata_pelajaran' => $master->mata_pelajaran,
                    'judul_tugas' => $master->judul_tugas,
                    'deskripsi' => $master->deskripsi,
                    'deadline' => $master->deadline,
                    'status' => 'belum',
                ]);

                foreach ($subList as $subJudul) {
                    SubTugas::create([
                        'tugas_id' => $tugas->id,
                        'judul_sub' => $subJudul,
                        'is_done' => false,
                    ]);
                }

                // MySQL trigger trg_after_insert_tugas handles notifications automatically in MySQL.
                if (DB::getDriverName() !== 'mysql') {
                    Notifikasi::create([
                        'user_id' => $siswa->id,
                        'tugas_id' => $tugas->id,
                        'judul_notif' => 'Tugas Sekolah: ' . $master->judul_tugas,
                        'pesan' => 'Mata pelajaran ' . $master->mata_pelajaran . ' — deadline ' . $master->deadline->format('d M Y H:i'),
                        'is_read' => false,
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.tugas.index')
            ->with('success', "Tugas sekolah berhasil dibagikan kepada {$targetStudents->count()} siswa!");
    }

    public function tugasShow($id)
    {
        $tugasSekolah = TugasSekolah::with([
            'guru',
            'tugasSiswa.user',
            'tugasSiswa.subTugas',
        ])->findOrFail($id);

        return view('admin.tugas.show', compact('tugasSekolah'));
    }

    public function tugasDestroy($id)
    {
        TugasSekolah::findOrFail($id)->delete();
        return redirect()->route('admin.tugas.index')->with('success', 'Tugas sekolah dan salinannya di daftar siswa berhasil dihapus.');
    }

    // MONITOR EMOTIONAL WELL-BEING SISWA (GURU)
    public function wellbeingIndex(Request $request)
    {
        $tingkatFilter = $request->query('tingkat', 'semua');

        $query = AsesmenWellbeing::with(['user', 'mood'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        if ($tingkatFilter !== 'semua') {
            $query->where('tingkat_wellbeing', $tingkatFilter);
        }

        $asesmenList = $query->get();
        $pertanyaanList = PertanyaanAsesmen::orderBy('urutan')->get();

        $avgWho5 = AsesmenWellbeing::count() > 0 ? (int) round(AsesmenWellbeing::avg('skor_who5')) : 0;
        $perluPerhatianCount = AsesmenWellbeing::whereIn('tingkat_wellbeing', ['Perlu Perhatian', 'Rentan'])->count();

        return view('admin.wellbeing.index', compact(
            'asesmenList',
            'pertanyaanList',
            'tingkatFilter',
            'avgWho5',
            'perluPerhatianCount'
        ));
    }

    // CRUD MASTER MOODS / EMOSI
    public function moodsIndex()
    {
        $moods = Mood::withCount(['jurnal', 'asesmenWellbeing'])->get();
        return view('admin.moods.index', compact('moods'));
    }

    public function moodsStore(Request $request)
    {
        $validated = $request->validate([
            'nama_mood' => ['required', 'string', 'max:50'],
            'emoji' => ['required', 'string', 'max:20'],
            'valence' => ['required', 'in:positif,netral,negatif'],
            'arousal' => ['required', 'in:rendah,sedang,tinggi'],
            'warna_badge' => ['nullable', 'string', 'max:20'],
            'deskripsi_emosi' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['warna_badge'] = $validated['warna_badge'] ?: '#7A1C1C';
        Mood::create($validated);

        return back()->with('success', 'Label emosi well-being berhasil ditambahkan!');
    }

    public function moodsDestroy($id)
    {
        Mood::findOrFail($id)->delete();
        return back()->with('success', 'Label emosi berhasil dihapus!');
    }
}
