@extends('layouts.app')
@section('title', 'Monitor Emotional Well-Being Siswa - Diarify')

@section('content')
    <div class="header-maroon rounded-3xl p-7 text-white shadow-xl mb-6 anime-stagger">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight">Monitoring Emotional Well-Being Siswa</h1>
                <p class="text-sm text-red-100 mt-0.5">Hasil asesmen berbasis WHO-5 Well-Being Index, SPANE (Diener), dan Deteksi Emosi Otomatis</p>
            </div>
            <div class="flex gap-3 text-xs">
                <div class="px-4 py-2.5 rounded-2xl bg-white/15 backdrop-blur-xs">
                    <p class="text-red-100 text-[10px] uppercase font-bold">Rata-rata WHO-5</p>
                    <p class="text-lg font-extrabold">{{ $avgWho5 }}/100</p>
                </div>
                <div class="px-4 py-2.5 rounded-2xl bg-white/15 backdrop-blur-xs">
                    <p class="text-red-100 text-[10px] uppercase font-bold">Perlu Perhatian</p>
                    <p class="text-lg font-extrabold">{{ $perluPerhatianCount }} Asesmen</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tingkat Well-Being -->
    <div class="flex flex-wrap gap-2 mb-6 anime-stagger">
        @foreach(['semua' => 'Semua', 'Sejahtera' => 'Sejahtera', 'Seimbang' => 'Seimbang', 'Perlu Perhatian' => 'Perlu Perhatian', 'Rentan' => 'Rentan'] as $key => $label)
            <a href="{{ route('admin.wellbeing.index', ['tingkat' => $key]) }}"
                class="spring-press px-4 py-2 rounded-full text-xs font-bold transition {{ $tingkatFilter === $key ? 'bg-maroon text-white shadow-md' : 'bg-white text-gray-600 border border-gray-200 hover:border-maroon/40' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Daftar Hasil Asesmen Siswa -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-8">
        @forelse($asesmenList as $item)
            @php
                $badgeClass = match ($item->tingkat_wellbeing) {
                    'Sejahtera' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'Seimbang' => 'bg-blue-50 text-blue-700 border-blue-200',
                    'Perlu Perhatian' => 'bg-amber-50 text-amber-700 border-amber-200',
                    default => 'bg-rose-50 text-rose-700 border-rose-200',
                };
            @endphp
            <div class="card-figma anime-stagger p-6">
                <div class="flex justify-between items-start gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-maroon-soft border border-maroon-border flex items-center justify-center text-2xl">
                            {{ $item->mood?->emoji ?? '🧠' }}
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">{{ $item->user->name }}</h3>
                            <p class="text-xs text-gray-500">{{ $item->tanggal->format('d F Y') }} • {{ $item->sumber_ai }}</p>
                        </div>
                    </div>
                    <span class="text-[11px] font-extrabold px-3 py-1 rounded-full border {{ $badgeClass }}">
                        {{ $item->tingkat_wellbeing }}
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-2.5 my-4 text-center">
                    <div class="p-2.5 rounded-xl bg-gray-50 border border-gray-100">
                        <p class="text-[10px] text-gray-500 font-bold">WHO-5</p>
                        <p class="text-base font-extrabold text-maroon">{{ $item->skor_who5 }}/100</p>
                    </div>
                    <div class="p-2.5 rounded-xl bg-gray-50 border border-gray-100">
                        <p class="text-[10px] text-gray-500 font-bold">Affect Balance</p>
                        <p class="text-base font-extrabold text-gray-800">{{ $item->affect_balance > 0 ? '+' . $item->affect_balance : $item->affect_balance }}</p>
                    </div>
                    <div class="p-2.5 rounded-xl bg-gray-50 border border-gray-100">
                        <p class="text-[10px] text-gray-500 font-bold">Emosi Terdeteksi</p>
                        <p class="text-xs font-extrabold text-maroon mt-1">{{ $item->emosi_terdeteksi }}</p>
                    </div>
                </div>

                <p class="text-xs text-gray-700 leading-relaxed bg-maroon-soft/40 p-3 rounded-xl border border-maroon-border/50">
                    <strong>Analisis Emosi:</strong> {{ $item->analisis_ai }}
                </p>

                @if(!empty($item->pemicu_terdeteksi))
                    <div class="flex flex-wrap gap-1.5 mt-3">
                        @foreach($item->pemicu_terdeteksi as $pemicu)
                            <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-700 font-semibold"># {{ $pemicu }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <div class="col-span-2 card-figma p-10 text-center text-gray-400">
                Belum ada data asesmen siswa pada filter ini.
            </div>
        @endforelse
    </div>

    <!-- Referensi Instrumen Asesmen -->
    <div class="card-figma anime-stagger p-6">
        <h2 class="font-bold text-gray-800 mb-2">📚 Daftar Butir Pertanyaan Alat Asesmen Aktif (WHO-5 & SPANE)</h2>
        <p class="text-xs text-gray-500 mb-4">Instrumen asesmen ini digunakan siswa sebagai dasar pengukuran kondisi emosional dan refleksi harian.</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($pertanyaanList as $p)
                <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-100 text-xs">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-extrabold text-maroon">{{ $p->kode_item }} ({{ $p->instrumen }})</span>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-white border font-semibold text-gray-600">{{ $p->dimensi }}</span>
                    </div>
                    <p class="text-gray-700">{{ $p->pertanyaan }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
