@extends('layouts.app')
@section('title', 'Tugas Saya - Diarify')

@section('content')
    @php
        $persen = $totalTugas > 0 ? round(($tugasSelesai / $totalTugas) * 100) : 0;
    @endphp

    <!-- Header Maroon + SVG Ring Gauge & Animated Progress Bar (animejs.com + 21st.dev) -->
    <div class="header-maroon rounded-3xl p-7 text-white shadow-xl mb-6 anime-stagger">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-5 mb-5 relative z-10">
            <div class="flex items-center gap-4">
                <!-- SVG Stroke-Draw Ring Gauge -->
                <div class="relative w-16 h-16 flex items-center justify-center shrink-0">
                    <svg class="w-16 h-16" viewBox="0 0 68 68">
                        <circle cx="34" cy="34" r="28" stroke="rgba(255,255,255,0.18)" stroke-width="5" fill="none" />
                        <circle class="svg-draw-ring" data-percent="{{ $persen }}" cx="34" cy="34" r="28" stroke="#FFFFFF" stroke-width="5" fill="none" />
                    </svg>
                    <span class="absolute text-xs font-extrabold anime-counter" data-target="{{ $persen }}" data-suffix="%">0%</span>
                </div>

                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight">Tugas Saya</h1>
                    <p class="text-sm text-red-100 mt-0.5">
                        <span class="font-bold text-white anime-counter" data-target="{{ $tugasAktif }}">0</span> Tugas Aktif •
                        <span class="font-bold text-white anime-counter" data-target="{{ $tugasSelesai }}">0</span> dari {{ $totalTugas }} tugas selesai
                    </p>
                </div>
            </div>

            <div class="flex gap-2.5">
                <a href="{{ route('user.tugas.export.pdf') }}" class="spring-press px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 backdrop-blur-sm text-xs font-bold transition">
                    📄 Export PDF
                </a>
                <button onclick="openElasticModal('modalTambahTugas')" class="btn-shimmer spring-press px-5 py-2.5 rounded-xl bg-white text-maroon font-extrabold text-xs shadow-md hover:bg-red-50 transition">
                    + Tambah Tugas
                </button>
            </div>
        </div>

        <div class="w-full bg-white/20 rounded-full h-3 overflow-hidden relative z-10">
            <div id="tugasLinearBar" class="bg-gradient-to-r from-amber-200 via-white to-red-100 h-3 rounded-full" style="width: 0%"></div>
        </div>
    </div>

    <!-- Tab Filter Status (Dribbble Pill Switcher + Motion Spring) -->
    <div class="flex flex-wrap gap-2 mb-6 anime-stagger">
        <a href="{{ route('user.tugas.index', ['status' => 'semua']) }}" class="spring-press px-5 py-2 rounded-full text-xs font-bold transition {{ $filter === 'semua' ? 'bg-maroon text-white shadow-md' : 'bg-white text-gray-600 border border-gray-200 hover:border-maroon/40' }}">
            Semua
        </a>
        <a href="{{ route('user.tugas.index', ['status' => 'belum']) }}" class="spring-press px-5 py-2 rounded-full text-xs font-bold transition {{ $filter === 'belum' ? 'bg-maroon text-white shadow-md' : 'bg-white text-gray-600 border border-gray-200 hover:border-maroon/40' }}">
            Belum
        </a>
        <a href="{{ route('user.tugas.index', ['status' => 'selesai']) }}" class="spring-press px-5 py-2 rounded-full text-xs font-bold transition {{ $filter === 'selesai' ? 'bg-maroon text-white shadow-md' : 'bg-white text-gray-600 border border-gray-200 hover:border-maroon/40' }}">
            Selesai
        </a>
    </div>

    <!-- Daftar Tugas & Sub-Tugas (Bento Grid + Motion.dev Spring Hover) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($tugasList as $tugas)
            <div class="card-figma motion-card anime-stagger p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <form action="{{ route('user.tugas.toggle', $tugas->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="spring-press w-6 h-6 mt-0.5 rounded-lg flex items-center justify-center border-2 transition {{ $tugas->status === 'selesai' ? 'bg-maroon border-maroon text-white shadow-sm' : 'border-maroon hover:bg-maroon-soft' }}">
                                    @if($tugas->status === 'selesai') ✓ @endif
                                </button>
                            </form>
                            <div>
                                <h3 class="font-bold text-gray-800 {{ $tugas->status === 'selesai' ? 'line-through text-gray-400' : '' }}">
                                    {{ $tugas->judul_tugas }}
                                </h3>
                                <p class="text-xs text-gray-500 mt-0.5">Deadline: {{ $tugas->deadline->format('l, d F Y • H:i') }}</p>
                            </div>
                        </div>

                        <form action="{{ route('user.tugas.destroy', $tugas->id) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-red-500 font-semibold hover:underline">Hapus</button>
                        </form>
                    </div>

                    @if($tugas->deskripsi)
                        <p class="text-xs text-gray-600 mt-3 bg-gray-50/90 border border-gray-100 p-3 rounded-xl">{{ $tugas->deskripsi }}</p>
                    @endif

                    <!-- Rincian Checklist Sub-Tugas -->
                    @if($tugas->subTugas->count() > 0)
                        <div class="mt-4 pt-3 border-t border-gray-100 space-y-2">
                            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Checklist Sub-Tugas:</p>
                            @foreach($tugas->subTugas as $sub)
                                <form action="{{ route('user.subtugas.toggle', $sub->id) }}" method="POST" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="spring-press w-4 h-4 rounded border flex items-center justify-center text-[10px] transition {{ $sub->is_done ? 'bg-emerald-600 border-emerald-600 text-white' : 'border-gray-400 hover:border-maroon' }}">
                                        @if($sub->is_done) ✓ @endif
                                    </button>
                                    <span class="text-xs {{ $sub->is_done ? 'line-through text-gray-400' : 'text-gray-700' }}">{{ $sub->judul_sub }}</span>
                                </form>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="mt-4 pt-3 border-t border-gray-100 flex justify-between items-center">
                    <span class="text-[11px] px-3 py-1 rounded-full text-white font-semibold shadow-sm" style="background: {{ $tugas->kategori->warna_label }}">
                        {{ $tugas->kategori->nama_kategori }}
                    </span>
                    <span class="text-[11px] font-extrabold px-2.5 py-0.5 rounded-full {{ $tugas->status === 'selesai' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ strtoupper($tugas->status) }}
                    </span>
                </div>
            </div>
        @empty
            <div class="col-span-2 card-figma anime-stagger p-10 text-center text-gray-400">
                Belum ada tugas pada filter ini.
            </div>
        @endforelse
    </div>

    <!-- Modal Tambah Tugas + Sub-Tugas (Elastic Modal) -->
    <div id="modalTambahTugas" class="hidden fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 z-50">
        <div class="modal-box bg-white rounded-3xl max-w-lg w-full p-7 shadow-2xl border border-maroon-border">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-extrabold text-maroon">Tambah Tugas Baru</h2>
                <button onclick="closeElasticModal('modalTambahTugas')" class="text-gray-400 hover:text-maroon text-2xl font-bold leading-none">&times;</button>
            </div>

            <form action="{{ route('user.tugas.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold mb-1">Judul Tugas</label>
                    <input type="text" name="judul_tugas" required class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Kategori</label>
                        <select name="kategori_id" required class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Deadline</label>
                        <input type="datetime-local" name="deadline" required class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold mb-1">Deskripsi (Opsional)</label>
                    <textarea name="deskripsi" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon"></textarea>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="block text-xs font-bold">Rincian Sub-Tugas (Checklist)</label>
                        <button type="button" onclick="tambahBarisSubTugas()" class="text-[11px] font-bold text-maroon hover:underline">+ Tambah Baris</button>
                    </div>
                    <div id="subTugasContainer" class="space-y-2 max-h-36 overflow-y-auto pr-1">
                        <input type="text" name="sub_tugas[]" placeholder="Sub-tugas 1 (opsional)" class="w-full px-3.5 py-2 rounded-xl border text-xs">
                        <input type="text" name="sub_tugas[]" placeholder="Sub-tugas 2 (opsional)" class="w-full px-3.5 py-2 rounded-xl border text-xs">
                    </div>
                </div>

                <button type="submit" class="btn-shimmer spring-press w-full py-3 rounded-xl bg-maroon text-white font-bold text-sm hover:bg-maroon-dark transition shadow-md">
                    Simpan Tugas
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const bar = document.getElementById('tugasLinearBar');
            if (bar) {
                anime({
                    targets: bar,
                    width: ['0%', '{{ $persen }}%'],
                    duration: 1150,
                    delay: 180,
                    easing: 'easeOutQuart'
                });
            }
        });

        function tambahBarisSubTugas() {
            const container = document.getElementById('subTugasContainer');
            const idx = container.children.length + 1;
            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'sub_tugas[]';
            input.placeholder = `Sub-tugas ${idx} (opsional)`;
            input.className = 'w-full px-3.5 py-2 rounded-xl border text-xs';
            container.appendChild(input);
            anime({
                targets: input,
                opacity: [0, 1],
                translateY: [-8, 0],
                duration: 320,
                easing: 'easeOutBack'
            });
        }
    </script>
@endsection
