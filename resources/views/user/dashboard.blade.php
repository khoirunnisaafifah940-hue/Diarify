@extends('layouts.app')
@section('title', 'Beranda - Diarify')

@section('content')
    @php
        $totalUpcoming = $tugasMendatang->count();
        $totalAcara = $acaraHariIni->count();
        $totalMoodLogs = $moodStats->sum('jurnal_count');
        $wellbeingScore = $latestAsesmen?->skor_who5 ?? 0;
    @endphp

    <!-- Hero Banner Maroon -->
    <div class="header-maroon rounded-3xl p-7 text-white shadow-xl mb-7 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 anime-stagger">
        <div class="flex items-center gap-5 relative z-10">
            <div id="heroMorphTrigger" title="Klik untuk ganti bentuk core!" class="relative w-20 h-20 flex items-center justify-center cursor-pointer select-none shrink-0">
                <svg class="w-20 h-20" viewBox="0 0 84 84">
                    <circle cx="42" cy="42" r="35" stroke="rgba(255,255,255,0.16)" stroke-width="5" fill="none" />
                    <circle class="svg-draw-ring" data-percent="{{ $wellbeingScore ?: 70 }}" cx="42" cy="42" r="35" stroke="#FDE68A" stroke-width="5" fill="none" />
                    <circle class="svg-draw-ring" data-percent="72" cx="42" cy="42" r="27" stroke="rgba(255,255,255,0.65)" stroke-width="2.5" stroke-dasharray="4 4" fill="none" />
                </svg>
                <div id="morphCoreBox" class="absolute w-10 h-10 bg-white text-maroon flex items-center justify-center text-xl font-extrabold shadow-md" style="border-radius: 32% 68% 60% 40% / 44% 40% 60% 56%;">
                    {{ $latestAsesmen?->mood?->emoji ?? '✨' }}
                </div>
            </div>

            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-[11px] font-bold tracking-wider uppercase mb-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-300 animate-ping"></span>
                    Ruang Belajar Siswa • Diarify
                </div>
                <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Halo, {{ Auth::user()->name }}</h1>
                <p class="text-sm text-red-100 mt-0.5">
                    @if($latestAsesmen)
                        Well-Being Terakhir: <strong class="text-white">{{ $latestAsesmen->emosi_terdeteksi }}</strong> (WHO-5: {{ $latestAsesmen->skor_who5 }}/100)
                    @else
                        Cek kondisi emosionalmu hari ini lewat Asesmen Emotional Well-Being!
                    @endif
                </p>
            </div>
        </div>

        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3.5 border border-white/20 relative z-10 shadow-inner">
            <p class="text-center text-xs font-bold mb-2 tracking-wide">{{ now()->translatedFormat('F Y') }}</p>
            <div class="flex gap-2">
                @for($i = -3; $i <= 3; $i++)
                    @php $day = now()->copy()->addDays($i); @endphp
                    <div class="spring-press w-10 py-1.5 rounded-xl text-center cursor-default transition {{ $i === 0 ? 'bg-white text-maroon font-extrabold shadow-md scale-105' : 'text-red-100 hover:bg-white/10' }}">
                        <p class="text-[10px]">{{ substr($day->translatedFormat('D'), 0, 1) }}</p>
                        <p class="text-sm">{{ $day->format('d') }}</p>
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <!-- Bento Mini Stats Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-7">
        <div class="card-figma motion-card anime-stagger p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500">Tugas Dari Guru</p>
                <p class="text-2xl font-extrabold text-maroon mt-1 anime-counter" data-target="{{ $tugasGuruAktif }}">0</p>
                <p class="text-[10px] text-gray-400">+ {{ $tugasPribadiAktif }} tugas tambahan</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-maroon-soft text-maroon flex items-center justify-center text-xl">📚</div>
        </div>

        <div class="card-figma motion-card anime-stagger p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500">Skor Well-Being</p>
                <p class="text-2xl font-extrabold text-emerald-700 mt-1 anime-counter" data-target="{{ $wellbeingScore }}" data-suffix="/100">0</p>
                <a href="{{ route('user.wellbeing.index') }}" class="text-[10px] font-bold text-maroon hover:underline">Cek Asesmen →</a>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">🧠</div>
        </div>

        <div class="card-figma motion-card anime-stagger p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500">Acara Terjadwal</p>
                <p class="text-2xl font-extrabold text-gray-800 mt-1 anime-counter" data-target="{{ $totalAcara }}">0</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">📅</div>
        </div>

        <div class="card-figma motion-card anime-stagger p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500">Notifikasi Baru</p>
                <p class="text-2xl font-extrabold text-rose-600 mt-1 anime-counter" data-target="{{ $unreadCount }}">0</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">🔔</div>
        </div>
    </div>

    <!-- Grid Utama Desktop -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom 1: Tugas Sekolah & Tambahan -->
        <div class="card-figma motion-card anime-stagger p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-gray-800 flex items-center gap-2">
                    <span class="text-maroon">📋</span> Tugas Mendatang
                </h2>
                <a href="{{ route('user.tugas.index') }}" class="text-xs font-bold text-maroon hover:underline">Lihat semua →</a>
            </div>

            <div class="space-y-3">
                @forelse($tugasMendatang as $tugas)
                    <div class="p-3.5 rounded-2xl border border-gray-100 bg-gray-50/80 hover:bg-maroon-soft/40 transition flex items-start gap-3">
                        <form action="{{ route('user.tugas.toggle', $tugas->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="spring-press w-5 h-5 mt-0.5 rounded-md border-2 border-maroon flex items-center justify-center hover:bg-maroon-soft"></button>
                        </form>
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-1 mb-1">
                                @if($tugas->sumber_tugas === 'guru')
                                    <span class="text-[9px] font-extrabold px-2 py-0.5 rounded-full bg-maroon text-white">Dari Guru</span>
                                @else
                                    <span class="text-[9px] font-extrabold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">Tugas Tambahan</span>
                                @endif
                            </div>
                            <p class="text-sm font-bold text-gray-800">{{ $tugas->judul_tugas }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">Deadline: {{ $tugas->deadline->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 text-center py-6">Tidak ada tugas mendatang</p>
                @endforelse
            </div>
        </div>

        <!-- Kolom 2: Emotional Well-Being & Acara -->
        <div class="space-y-6">
            <div class="card-figma motion-card anime-stagger p-6">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="font-bold text-gray-800">🧠 Emotional Well-Being</h2>
                    <a href="{{ route('user.wellbeing.index') }}" class="text-xs font-bold text-maroon hover:underline">Asesmen →</a>
                </div>
                @if($latestAsesmen)
                    <div class="p-4 rounded-2xl bg-maroon-soft/60 border border-maroon-border">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="text-3xl">{{ $latestAsesmen->mood?->emoji ?? '🧠' }}</span>
                            <div>
                                <p class="text-sm font-extrabold text-gray-800">{{ $latestAsesmen->emosi_terdeteksi }}</p>
                                <p class="text-[11px] text-maroon font-bold">{{ $latestAsesmen->tingkat_wellbeing }} • WHO-5: {{ $latestAsesmen->skor_who5 }}/100</p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-600 leading-relaxed">{{ $latestAsesmen->rekomendasi_ai }}</p>
                    </div>
                @else
                    <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 text-center">
                        <p class="text-xs text-gray-500 mb-3">Kamu belum melakukan check-in Emotional Well-Being hari ini.</p>
                        <a href="{{ route('user.wellbeing.index') }}" class="inline-block px-4 py-2 rounded-xl bg-maroon text-white text-xs font-bold">
                            Mulai Asesmen Well-Being
                        </a>
                    </div>
                @endif
            </div>

            <div class="card-figma motion-card anime-stagger p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="font-bold text-gray-800 flex items-center gap-2">
                        <span class="text-maroon">📅</span> Acara Mendatang
                    </h2>
                    <a href="{{ route('user.acara.index') }}" class="text-xs font-bold text-maroon hover:underline">Lihat semua →</a>
                </div>

                <div class="space-y-3">
                    @forelse($acaraHariIni as $acara)
                        <div class="p-3.5 rounded-2xl border border-gray-100 bg-gray-50/80 flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-xl bg-maroon text-white flex flex-col items-center justify-center font-extrabold shrink-0 shadow-sm">
                                <span class="text-base leading-none">{{ $acara->waktu_mulai->format('d') }}</span>
                                <span class="text-[10px] uppercase">{{ $acara->waktu_mulai->format('M') }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">{{ $acara->nama_acara }}</p>
                                <p class="text-xs text-gray-500">{{ $acara->waktu_mulai->format('d M Y • H:i') }}</p>
                                <p class="text-[11px] text-maroon font-medium mt-0.5">📍 {{ $acara->lokasi }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400 text-center py-4">Belum ada jadwal acara.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Kolom 3: Notifikasi Otomatis & Grafik Emosi -->
        <div class="space-y-6">
            <div class="card-figma motion-card anime-stagger p-6">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="font-bold text-gray-800">🔔 Pengingat Otomatis</h2>
                    <span class="text-xs px-2.5 py-0.5 rounded-full bg-maroon text-white font-bold">{{ $unreadCount }} Baru</span>
                </div>
                <div class="space-y-2.5 max-h-52 overflow-y-auto pr-1">
                    @forelse($notifikasi as $notif)
                        <div class="p-3 rounded-xl text-xs border {{ $notif->is_read ? 'bg-white border-gray-100 text-gray-500' : 'bg-maroon-soft border-maroon-border text-gray-800' }}">
                            <div class="flex justify-between items-start gap-2">
                                <p class="font-bold text-maroon">{{ $notif->judul_notif }}</p>
                                @if(!$notif->is_read)
                                    <form action="{{ route('user.notifikasi.baca', $notif->id) }}" method="POST">
                                        @csrf
                                        <button class="text-[10px] underline text-maroon font-semibold">Tandai dibaca</button>
                                    </form>
                                @endif
                            </div>
                            <p class="mt-0.5">{{ $notif->pesan }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 text-center py-4">Belum ada notifikasi.</p>
                    @endforelse
                </div>
            </div>

            <div class="card-figma motion-card anime-stagger p-6">
                <h2 class="font-bold text-gray-800 mb-3">Statistik Emosi Jurnal ({{ $totalMoodLogs }})</h2>
                <canvas id="userMoodChart" height="150"></canvas>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const core = document.getElementById('morphCoreBox');
            const trigger = document.getElementById('heroMorphTrigger');
            const shapes = [
                '32% 68% 60% 40% / 44% 40% 60% 56%',
                '64% 36% 35% 65% / 58% 62% 38% 42%',
                '50% 50% 50% 50% / 50% 50% 50% 50%',
                '24% 76% 48% 52% / 36% 44% 56% 64%'
            ];
            let shapeIdx = 0;

            if (core) {
                anime({
                    targets: core,
                    borderRadius: shapes,
                    rotate: [-6, 6],
                    duration: 4200,
                    direction: 'alternate',
                    loop: true,
                    easing: 'easeInOutSine'
                });
            }

            if (trigger && core) {
                trigger.addEventListener('click', () => {
                    shapeIdx = (shapeIdx + 1) % shapes.length;
                    anime({
                        targets: core,
                        scale: [1, 1.28, 1],
                        rotate: '+=180',
                        borderRadius: shapes[shapeIdx],
                        duration: 650,
                        easing: 'spring(1, 85, 10, 0)'
                    });
                });
            }
        });

        const ctx = document.getElementById('userMoodChart');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($moodStats->pluck('nama_mood')) !!},
                datasets: [{
                    data: {!! json_encode($moodStats->pluck('jurnal_count')) !!},
                    backgroundColor: ['#7A1C1C', '#D97706', '#2E7D32', '#2563EB', '#DC2626', '#6B7280'],
                }]
            },
            options: { plugins: { legend: { position: 'bottom' } } }
        });
    </script>
@endsection
