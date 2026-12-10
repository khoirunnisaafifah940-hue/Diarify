@extends('layouts.app')
@section('title', 'Jurnal Saya - Diarify')

@section('content')
    <!-- Header Maroon -->
    <div class="header-maroon rounded-3xl p-7 text-white shadow-xl mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 anime-stagger">
        <div class="relative z-10">
            <h1 class="text-2xl font-extrabold tracking-tight">Jurnal Saya</h1>
            <p class="text-sm text-red-100 mt-0.5">
                <span class="font-bold text-white anime-counter" data-target="{{ $bulanIniCount }}">0</span> Catatan bulan ini • Terintegrasi Deteksi Emosi Otomatis
            </p>
        </div>

        <div class="flex flex-wrap gap-2.5 relative z-10">
            <a href="{{ route('user.wellbeing.index') }}" class="spring-press px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-xs font-bold transition">
                🧠 Asesmen Well-Being
            </a>
            <a href="{{ route('user.jurnal.export.pdf') }}" class="spring-press px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-xs font-bold transition">
                📄 Export PDF
            </a>
            <button onclick="openElasticModal('modalTambahJurnal')" class="btn-shimmer spring-press px-5 py-2.5 rounded-xl bg-white text-maroon font-extrabold text-xs shadow-md hover:bg-red-50 transition">
                + Tulis Jurnal
            </button>
        </div>
    </div>

    <!-- Filter Emosi & Sorting -->
    <form method="GET" action="{{ route('user.jurnal.index') }}" class="card-figma anime-stagger p-4 mb-6 flex flex-wrap items-center gap-4">
        <div class="flex items-center gap-2">
            <label class="text-xs font-bold text-gray-600">Filter Emosi:</label>
            <select name="mood_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border text-xs focus:outline-none focus:border-maroon">
                <option value="">Semua Emosi</option>
                @foreach($moods as $m)
                    <option value="{{ $m->id }}" {{ $moodFilter == $m->id ? 'selected' : '' }}>
                        {{ $m->emoji }} {{ $m->nama_mood }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <label class="text-xs font-bold text-gray-600">Urutkan:</label>
            <select name="sort" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border text-xs focus:outline-none focus:border-maroon">
                <option value="desc" {{ $sort === 'desc' ? 'selected' : '' }}>Terbaru</option>
                <option value="asc" {{ $sort === 'asc' ? 'selected' : '' }}>Terlama</option>
            </select>
        </div>
    </form>

    <!-- Daftar Kartu Jurnal -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($jurnals as $jurnal)
            <div class="card-figma motion-card anime-stagger p-6 flex justify-between items-start gap-4">
                <div class="flex-1">
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span class="text-[11px] font-bold text-maroon bg-maroon-soft border border-maroon-border px-3 py-0.5 rounded-full">
                            {{ $jurnal->tanggal->format('d F Y') }}
                        </span>
                        @if($jurnal->deteksi_emosi_ai)
                            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full">
                                ✨ Emosi: {{ $jurnal->deteksi_emosi_ai }}
                            </span>
                        @endif
                    </div>
                    <h3 class="font-bold text-base text-gray-800">{{ $jurnal->judul }}</h3>
                    <p class="text-xs text-gray-600 mt-2 leading-relaxed whitespace-pre-line">{{ $jurnal->isi }}</p>

                    <div class="mt-4 pt-3 border-t border-gray-100 flex gap-3">
                        <form action="{{ route('user.jurnal.destroy', $jurnal->id) }}" method="POST" onsubmit="return confirm('Hapus catatan jurnal ini?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-red-500 font-semibold hover:underline">Hapus</button>
                        </form>
                    </div>
                </div>

                <div class="spring-press w-20 min-h-16 px-2 py-2 rounded-2xl bg-gradient-to-b from-amber-50 to-orange-50 border border-amber-200 flex flex-col items-center justify-center shrink-0 shadow-xs text-center">
                    <span class="text-3xl">{{ $jurnal->mood->emoji }}</span>
                    <span class="text-[10px] font-bold text-gray-700 mt-0.5 leading-tight">{{ $jurnal->mood->nama_mood }}</span>
                </div>
            </div>
        @empty
            <div class="col-span-2 card-figma anime-stagger p-10 text-center text-gray-400">
                Belum ada catatan jurnal. Yuk mulai tulis ceritamu hari ini atau lakukan asesmen Emotional Well-Being!
            </div>
        @endforelse
    </div>

    <!-- Modal Tambah Jurnal + Deteksi Emosi Otomatis -->
    <div id="modalTambahJurnal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 z-50">
        <div class="modal-box bg-white rounded-3xl max-w-lg w-full p-7 shadow-2xl border border-maroon-border max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-extrabold text-maroon">Tulis Catatan Jurnal</h2>
                <button onclick="closeElasticModal('modalTambahJurnal')" class="text-gray-400 hover:text-maroon text-2xl font-bold leading-none">&times;</button>
            </div>

            <form action="{{ route('user.jurnal.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="deteksi_emosi_ai" id="jurnalDeteksiAiInput">

                <div>
                    <label class="block text-xs font-bold mb-1">Judul Jurnal</label>
                    <input type="text" name="judul" placeholder="Contoh: Hari yang penuh pembelajaran" required class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label class="block text-xs font-bold">Cerita Hari Ini</label>
                        <button type="button" onclick="deteksiEmosiJurnalAI()" id="btnDeteksiAi"
                            class="text-[11px] font-extrabold px-3 py-1 rounded-full bg-maroon-soft text-maroon border border-maroon-border hover:bg-maroon hover:text-white transition">
                            ✨ Deteksi Emosi Otomatis
                        </button>
                    </div>
                    <textarea id="jurnalIsiInput" name="isi" rows="4" placeholder="Tuliskan perasaan dan aktivitasmu hari ini, lalu klik Deteksi Emosi Otomatis..." required class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon"></textarea>
                </div>

                <!-- Box Hasil Deteksi Otomatis -->
                <div id="aiJurnalResultBox" class="hidden p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="font-extrabold text-emerald-800" id="aiJurnalTitle">✨ Emosi Terdeteksi</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-white text-emerald-700" id="aiJurnalConf"></span>
                    </div>
                    <p class="text-gray-700" id="aiJurnalAnalisis"></p>
                    <p class="text-emerald-800 font-medium" id="aiJurnalRekom"></p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Emosi / Well-Being</label>
                        <select name="mood_id" id="jurnalMoodSelect" required class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
                            @foreach($moods as $m)
                                <option value="{{ $m->id }}">{{ $m->emoji }} {{ $m->nama_mood }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
                    </div>
                </div>

                <button type="submit" class="btn-shimmer spring-press w-full py-3 rounded-xl bg-maroon text-white font-bold text-sm hover:bg-maroon-dark transition shadow-md">
                    Simpan Jurnal
                </button>
            </form>
        </div>
    </div>

    <script>
        async function deteksiEmosiJurnalAI() {
            const isi = document.getElementById('jurnalIsiInput').value.trim();
            const btn = document.getElementById('btnDeteksiAi');
            const box = document.getElementById('aiJurnalResultBox');

            if (isi.length < 5) {
                alert('Tuliskan minimal beberapa kata di cerita harimu agar sistem dapat mendeteksi emosimu.');
                return;
            }

            btn.textContent = '⏳ Menganalisis...';
            btn.disabled = true;

            try {
                const res = await fetch('{{ route("user.wellbeing.analyze") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ isi })
                });

                const data = await res.json();
                if (res.ok) {
                    if (data.mood_id) {
                        document.getElementById('jurnalMoodSelect').value = data.mood_id;
                    }
                    document.getElementById('jurnalDeteksiAiInput').value = data.emosi_terdeteksi || '';
                    document.getElementById('aiJurnalTitle').textContent = `✨ ${data.mood_emoji || '🧠'} Terdeteksi: ${data.emosi_terdeteksi}`;
                    document.getElementById('aiJurnalConf').textContent = `Akurasi ${data.confidence_ai}%`;
                    document.getElementById('aiJurnalAnalisis').textContent = data.analisis_ai || '';
                    document.getElementById('aiJurnalRekom').textContent = 'Saran: ' + (data.rekomendasi_ai || '');
                    box.classList.remove('hidden');
                }
            } catch (e) {
                alert('Gagal menganalisis teks jurnal.');
            } finally {
                btn.textContent = '✨ Deteksi Emosi Otomatis';
                btn.disabled = false;
            }
        }
    </script>
@endsection
