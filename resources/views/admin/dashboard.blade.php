@extends('layouts.app')
@section('title', 'Dashboard Guru - Diarify')

@section('content')
    @php
        $persenSelesai = $totalTugasSiswa > 0 ? round(($tugasGuruSelesai / $totalTugasSiswa) * 100) : 0;
    @endphp

    <div class="header-maroon rounded-3xl p-7 text-white shadow-xl mb-7 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 anime-stagger">
        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-[11px] font-bold tracking-wider uppercase mb-2">
                Panel Guru & Administrator
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Dashboard Guru</h1>
            <p class="text-sm text-red-100 mt-0.5">Kelola tugas sekolah, pantau progres siswa, dan monitor Emotional Well-Being kelas</p>
        </div>

        <div class="flex flex-wrap gap-2.5 relative z-10">
            <a href="{{ route('admin.wellbeing.index') }}" class="spring-press px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-xs font-bold transition">
                🧠 Pantau Well-Being
            </a>
            <a href="{{ route('admin.tugas.index') }}" class="btn-shimmer spring-press px-5 py-2.5 rounded-xl bg-white text-maroon font-extrabold text-xs shadow-md hover:bg-red-50 transition">
                + Kelola Tugas Sekolah
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-7">
        <div class="card-figma motion-card anime-stagger p-5 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-semibold">Total Siswa</p>
                <p class="text-3xl font-extrabold text-maroon mt-1 anime-counter" data-target="{{ $totalSiswa }}">0</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-maroon-soft text-maroon flex items-center justify-center text-xl">🎓</div>
        </div>

        <div class="card-figma motion-card anime-stagger p-5 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-semibold">Tugas Sekolah</p>
                <p class="text-3xl font-extrabold text-gray-800 mt-1 anime-counter" data-target="{{ $totalTugasSekolah }}">0</p>
                <p class="text-[11px] text-emerald-700 font-semibold mt-0.5">{{ $persenSelesai }}% tugas siswa selesai</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">📚</div>
        </div>

        <div class="card-figma motion-card anime-stagger p-5 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-semibold">Asesmen Well-Being</p>
                <p class="text-3xl font-extrabold text-emerald-700 mt-1 anime-counter" data-target="{{ $totalAsesmen }}">0</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">🧠</div>
        </div>

        <div class="card-figma motion-card anime-stagger p-5 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-semibold">Rata-rata WHO-5</p>
                <p class="text-3xl font-extrabold text-maroon mt-1 anime-counter" data-target="{{ $avgWho5 }}" data-suffix="/100">0</p>
                <p class="text-[11px] text-gray-400 mt-0.5">{{ $totalJurnal }} catatan jurnal</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">💛</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Tugas Sekolah Terbaru -->
        <div class="lg:col-span-2 card-figma anime-stagger p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-gray-800">📚 Progres Tugas Sekolah Terbaru</h2>
                <a href="{{ route('admin.tugas.index') }}" class="text-xs font-bold text-maroon hover:underline">Lihat semua →</a>
            </div>

            <div class="space-y-3">
                @forelse($tugasSekolahTerbaru as $ts)
                    @php
                        $ratio = $ts->total_ditugaskan > 0 ? round(($ts->total_selesai / $ts->total_ditugaskan) * 100) : 0;
                    @endphp
                    <div class="p-4 rounded-2xl border border-gray-100 bg-gray-50/70 hover:bg-maroon-soft/30 transition">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-maroon text-white">{{ $ts->mata_pelajaran }}</span>
                                    <span class="text-[11px] text-gray-500">Deadline: {{ $ts->deadline->format('d M Y, H:i') }}</span>
                                </div>
                                <h3 class="font-bold text-gray-800 mt-1">{{ $ts->judul_tugas }}</h3>
                            </div>
                            <a href="{{ route('admin.tugas.show', $ts->id) }}" class="text-xs font-bold text-maroon hover:underline shrink-0">
                                Detail ({{ $ts->total_selesai }}/{{ $ts->total_ditugaskan }} selesai) →
                            </a>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2 mt-3 overflow-hidden">
                            <div class="bg-maroon h-2 rounded-full" style="width: {{ $ratio }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 text-center py-8">Belum ada tugas sekolah yang dibuat guru.</p>
                @endforelse
            </div>
        </div>

        <!-- Perlu Perhatian & Chart Emosi -->
        <div class="space-y-6">
            <div class="card-figma anime-stagger p-6">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="font-bold text-gray-800">⚠️ Perhatian Well-Being</h2>
                    <a href="{{ route('admin.wellbeing.index') }}" class="text-xs font-bold text-maroon hover:underline">Semua →</a>
                </div>
                <div class="space-y-2.5">
                    @forelse($siswaPerluPerhatian as $as)
                        <div class="p-3 rounded-xl bg-amber-50/80 border border-amber-200 text-xs">
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-gray-800">{{ $as->user->name }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700">
                                    WHO-5: {{ $as->skor_who5 }}
                                </span>
                            </div>
                            <p class="text-gray-600 mt-1">Emosi: <strong>{{ $as->emosi_terdeteksi }}</strong> • {{ $as->tanggal->format('d M Y') }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl p-3 text-center">
                            Semua siswa saat ini berada pada kondisi well-being yang baik.
                        </p>
                    @endforelse
                </div>
            </div>

            <div class="card-figma anime-stagger p-6">
                <h2 class="font-bold text-gray-800 mb-3">📊 Distribusi Emosi Siswa</h2>
                <canvas id="adminMoodChart" height="160"></canvas>
            </div>
        </div>
    </div>

    <script>
        new Chart(document.getElementById('adminMoodChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($moodStats->pluck('nama_mood')) !!},
                datasets: [{
                    label: 'Jurnal',
                    data: {!! json_encode($moodStats->pluck('jurnal_count')) !!},
                    backgroundColor: '#7A1C1C',
                    borderRadius: 6,
                }, {
                    label: 'Asesmen Well-Being',
                    data: {!! json_encode($moodStats->pluck('asesmen_wellbeing_count')) !!},
                    backgroundColor: '#D97706',
                    borderRadius: 6,
                }]
            },
            options: {
                plugins: { legend: { position: 'bottom' } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    </script>
@endsection
