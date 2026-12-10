@extends('layouts.app')
@section('title', 'Asesmen Emotional Well-Being - Diarify')

@section('content')
    @php
        $latestScore = $latest?->skor_who5 ?? 0;
    @endphp

    <!-- Hero Banner Emotional Well-Being -->
    <div class="header-maroon rounded-3xl p-7 text-white shadow-xl mb-7 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 anime-stagger">
        <div class="flex items-center gap-5 relative z-10">
            <div class="relative w-20 h-20 flex items-center justify-center shrink-0">
                <svg class="w-20 h-20" viewBox="0 0 84 84">
                    <circle cx="42" cy="42" r="35" stroke="rgba(255,255,255,0.18)" stroke-width="5" fill="none" />
                    <circle class="svg-draw-ring" data-percent="{{ $latestScore }}" cx="42" cy="42" r="35" stroke="#FDE68A" stroke-width="5" fill="none" />
                </svg>
                <div class="absolute text-center">
                    <span class="text-base font-extrabold anime-counter" data-target="{{ $latestScore }}">0</span>
                    <p class="text-[9px] text-red-100 leading-none">WHO-5</p>
                </div>
            </div>

            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-[11px] font-bold tracking-wider uppercase mb-1.5">
                    🧠 Instrumen Asesmen Emotional Well-Being
                </div>
                <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Emotional Well-Being</h1>
                <p class="text-sm text-red-100 mt-0.5">
                    @if($latest)
                        Emosi terdeteksi terakhir: <strong class="text-white">{{ $latest->mood?->emoji }} {{ $latest->emosi_terdeteksi }}</strong>
                        ({{ $latest->tingkat_wellbeing }}) • Rata-rata WHO-5: {{ $avgWho5 }}/100
                    @else
                        Jawab pertanyaan asesmen singkat & ceritakan harimu untuk mengetahui kondisi emosionalmu
                    @endif
                </p>
            </div>
        </div>

        <a href="#formAsesmen" class="btn-shimmer spring-press relative z-10 px-5 py-2.5 rounded-xl bg-white text-maroon font-extrabold text-xs shadow-md hover:bg-red-50 transition">
            ✨ Mulai Asesmen Sekarang
        </a>
    </div>

    <!-- Hasil Analisis Terakhir -->
    @if($latest)
        @php
            $statusColor = match ($latest->tingkat_wellbeing) {
                'Sejahtera' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'Seimbang' => 'bg-blue-50 text-blue-700 border-blue-200',
                'Perlu Perhatian' => 'bg-amber-50 text-amber-700 border-amber-200',
                default => 'bg-rose-50 text-rose-700 border-rose-200',
            };
        @endphp
        <div class="card-figma anime-stagger p-6 mb-7 border-2 border-maroon/15">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-5">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-maroon-soft border border-maroon-border flex items-center justify-center text-4xl shadow-xs">
                        {{ $latest->mood?->emoji ?? '🧠' }}
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[11px] font-extrabold px-3 py-0.5 rounded-full border {{ $statusColor }}">
                                {{ $latest->tingkat_wellbeing }}
                            </span>
                            <span class="text-[11px] font-bold px-3 py-0.5 rounded-full bg-maroon text-white">
                                ✨ {{ $latest->sumber_ai }} • Akurasi {{ $latest->confidence_ai }}%
                            </span>
                        </div>
                        <h2 class="text-xl font-extrabold text-gray-900 mt-1">
                            Emosi Terdeteksi: {{ $latest->emosi_terdeteksi }}
                        </h2>
                        <p class="text-xs text-gray-500">Asesmen tanggal {{ $latest->tanggal->format('d F Y') }}</p>
                    </div>
                </div>

                @if(!$latest->jurnal)
                    <form action="{{ route('user.wellbeing.jurnal', $latest->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="spring-press px-4 py-2.5 rounded-xl bg-maroon text-white text-xs font-bold shadow-md hover:bg-maroon-dark transition">
                            📔 Simpan ke Jurnal Saya
                        </button>
                    </form>
                @else
                    <a href="{{ route('user.jurnal.index') }}" class="px-4 py-2 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                        ✓ Sudah Tersimpan di Jurnal
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-5">
                <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-100">
                    <p class="text-[11px] font-bold text-gray-500">WHO-5 Well-Being Index</p>
                    <p class="text-2xl font-extrabold text-maroon mt-0.5">{{ $latest->skor_who5 }}<span class="text-xs text-gray-400">/100</span></p>
                </div>
                <div class="p-3.5 rounded-2xl bg-emerald-50/60 border border-emerald-100">
                    <p class="text-[11px] font-bold text-emerald-700">Afek Positif (SPANE-P)</p>
                    <p class="text-2xl font-extrabold text-emerald-800 mt-0.5">{{ $latest->skor_positif }}<span class="text-xs text-emerald-500">/15</span></p>
                </div>
                <div class="p-3.5 rounded-2xl bg-rose-50/60 border border-rose-100">
                    <p class="text-[11px] font-bold text-rose-700">Afek Negatif (SPANE-N)</p>
                    <p class="text-2xl font-extrabold text-rose-800 mt-0.5">{{ $latest->skor_negatif }}<span class="text-xs text-rose-500">/15</span></p>
                </div>
                <div class="p-3.5 rounded-2xl bg-amber-50/60 border border-amber-100">
                    <p class="text-[11px] font-bold text-amber-800">Affect Balance</p>
                    <p class="text-2xl font-extrabold text-amber-900 mt-0.5">
                        {{ $latest->affect_balance > 0 ? '+' . $latest->affect_balance : $latest->affect_balance }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-maroon-soft/60 border border-maroon-border">
                    <p class="text-xs font-extrabold text-maroon mb-1">🔍 Penjelasan Kondisi Emosional</p>
                    <p class="text-xs text-gray-700 leading-relaxed">{{ $latest->analisis_ai }}</p>
                    @if(!empty($latest->pemicu_terdeteksi))
                        <div class="flex flex-wrap gap-1.5 mt-2.5">
                            @foreach($latest->pemicu_terdeteksi as $pemicu)
                                <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-white border border-maroon-border text-maroon font-bold">
                                    # {{ $pemicu }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200">
                    <p class="text-xs font-extrabold text-emerald-800 mb-1">💡 Rekomendasi Self-Care & Belajar</p>
                    <p class="text-xs text-gray-700 leading-relaxed">{{ $latest->rekomendasi_ai }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Form Asesmen Interaktif -->
        <div id="formAsesmen" class="lg:col-span-7 card-figma anime-stagger p-6">
            <div class="flex justify-between items-start gap-3 mb-4">
                <div>
                    <h2 class="text-lg font-extrabold text-maroon">Asesmen Emotional Well-Being</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Jawab sesuai apa yang paling menggambarkan kondisimu hari ini (0 = Tidak Pernah, 5 = Selalu)</p>
                </div>
                <span id="progressCounter" class="text-xs font-extrabold px-3 py-1 rounded-full bg-maroon-soft text-maroon border border-maroon-border shrink-0">
                    0 / {{ $pertanyaans->count() }} Terjawab
                </span>
            </div>

            <form action="{{ route('user.wellbeing.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Asesmen</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                        class="px-3.5 py-2 rounded-xl border text-xs focus:outline-none focus:border-maroon">
                </div>

                <div class="space-y-4">
                    @foreach($pertanyaans as $idx => $p)
                        <div class="p-4 rounded-2xl bg-gray-50/80 border border-gray-100">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full {{ $p->instrumen === 'SPANE-N' ? 'bg-rose-50 text-rose-700' : 'bg-maroon-soft text-maroon' }}">
                                    {{ $p->instrumen }} • {{ $p->dimensi }}
                                </span>
                                <span class="text-[10px] text-gray-400 font-bold">No. {{ $idx + 1 }}</span>
                            </div>
                            <p class="text-xs font-semibold text-gray-800 mb-3">{{ $p->pertanyaan }}</p>

                            <div class="grid grid-cols-6 gap-1.5">
                                @php
                                    $skalaLabels = ['0' => 'Tidak', '1' => 'Jarang', '2' => 'Kadang', '3' => 'Cukup', '4' => 'Sering', '5' => 'Selalu'];
                                @endphp
                                @foreach($skalaLabels as $val => $lbl)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="jawaban[{{ $p->id }}]" value="{{ $val }}" required
                                            onchange="updateAsesmenProgress()"
                                            class="peer sr-only">
                                        <div class="py-2 px-1 rounded-xl border border-gray-200 bg-white text-center transition peer-checked:bg-maroon peer-checked:text-white peer-checked:border-maroon hover:border-maroon/50">
                                            <p class="text-xs font-extrabold">{{ $val }}</p>
                                            <p class="text-[9px] opacity-80">{{ $lbl }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Refleksi Terbuka untuk Analisis Emosi -->
                <div class="p-4 rounded-2xl bg-maroon-soft/50 border border-maroon-border">
                    <label class="block text-xs font-extrabold text-maroon mb-1">
                        💬 Ceritakan Perasaanmu Sekarang
                    </label>
                    <p class="text-[11px] text-gray-500 mb-2">
                        Tulis bebas apa yang sedang kamu pikirkan atau rasakan (misal soal tugas sekolah, teman, energi, atau pencapaianmu).
                    </p>
                    <div class="flex flex-wrap gap-1.5 mb-2.5">
                        @foreach([
                            'Hari ini aku merasa senang dan lega karena tugas bisa dicicil dengan baik.',
                            'Aku agak cemas dan overthinking karena beberapa deadline tugas sekolah mepet.',
                            'Rasanya capek banget dan lelah secara mental, butuh istirahat sebentar.'
                        ] as $chip)
                            <button type="button" onclick="isiContohRefleksi('{{ $chip }}')"
                                class="text-[10px] px-2.5 py-1 rounded-full bg-white border border-maroon-border text-maroon font-semibold hover:bg-maroon hover:text-white transition">
                                + Contoh cerita
                            </button>
                        @endforeach
                    </div>
                    <textarea id="refleksiTeksInput" name="refleksi_teks" rows="3"
                        placeholder="Contoh: Hari ini aku merasa cukup lelah karena banyak tugas, tapi masih berusaha fokus..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-maroon-border bg-white text-xs focus:outline-none focus:border-maroon"></textarea>
                </div>

                <button type="submit" class="btn-shimmer spring-press w-full py-3.5 rounded-xl bg-maroon text-white font-extrabold text-sm hover:bg-maroon-dark transition shadow-lg">
                    ✨ Kirim Asesmen & Lihat Hasil Emosi
                </button>
            </form>
        </div>

        <!-- Kolom Kanan: Grafik Tren, Referensi Ilmiah, & Riwayat -->
        <div class="lg:col-span-5 space-y-6">
            <div class="card-figma anime-stagger p-6">
                <h2 class="font-bold text-gray-800 mb-3">📈 Tren Skor WHO-5 Well-Being</h2>
                @if($chartRows->count() > 0)
                    <canvas id="who5TrendChart" height="170"></canvas>
                @else
                    <p class="text-xs text-gray-400 text-center py-8">Grafik akan muncul setelah asesmen pertamamu tersimpan.</p>
                @endif
            </div>

            <!-- Referensi Ilmiah Alat Asesmen -->
            <div class="card-figma anime-stagger p-6">
                <h2 class="font-bold text-gray-800 mb-2">📚 Referensi Alat Asesmen</h2>
                <div class="space-y-2.5 text-xs text-gray-600 leading-relaxed">
                    <div class="p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <p class="font-bold text-maroon">1. WHO-5 Well-Being Index (WHO, 1998)</p>
                        <p>5 indikator positif kesejahteraan psikologis & vitalitas (skor 0–100; skor &lt; 50 menandakan perlunya perhatian/dukungan).</p>
                    </div>
                    <div class="p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <p class="font-bold text-maroon">2. SPANE (Diener et al., 2010)</p>
                        <p>Scale of Positive and Negative Experience untuk menghitung keseimbangan afek positif dan negatif (<em>Affect Balance</em>).</p>
                    </div>
                    <div class="p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <p class="font-bold text-maroon">3. Circumplex Model of Affect (Russell, 1980)</p>
                        <p>Memetakan emosi berdasarkan sumbu Valensi (Positif–Negatif) dan Arousal/Energi secara otomatis pada Diarify.</p>
                    </div>
                </div>
            </div>

            <!-- Riwayat Singkat -->
            <div class="card-figma anime-stagger p-6">
                <h2 class="font-bold text-gray-800 mb-3">🕒 Riwayat Check-In Well-Being</h2>
                <div class="space-y-2.5 max-h-72 overflow-y-auto pr-1">
                    @forelse($riwayat as $row)
                        <div class="p-3 rounded-xl border border-gray-100 bg-gray-50/70 flex items-center justify-between gap-2 text-xs">
                            <div class="flex items-center gap-2.5">
                                <span class="text-2xl">{{ $row->mood?->emoji ?? '🧠' }}</span>
                                <div>
                                    <p class="font-bold text-gray-800">{{ $row->emosi_terdeteksi }}</p>
                                    <p class="text-[11px] text-gray-500">{{ $row->tanggal->format('d M Y') }} • {{ $row->tingkat_wellbeing }}</p>
                                </div>
                            </div>
                            <span class="font-extrabold text-maroon bg-white px-2.5 py-1 rounded-lg border">
                                {{ $row->skor_who5 }}/100
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 text-center py-4">Belum ada riwayat asesmen.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateAsesmenProgress() {
            const total = {{ $pertanyaans->count() }};
            const checked = document.querySelectorAll('#formAsesmen input[type="radio"]:checked').length;
            const badge = document.getElementById('progressCounter');
            if (badge) {
                badge.textContent = `${checked} / ${total} Terjawab`;
            }
        }

        function isiContohRefleksi(text) {
            const box = document.getElementById('refleksiTeksInput');
            if (box) {
                box.value = text;
                box.focus();
            }
        }

        @if($chartRows->count() > 0)
            new Chart(document.getElementById('who5TrendChart'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartRows->map(fn($r) => $r->tanggal->format('d M'))) !!},
                    datasets: [{
                        label: 'Skor WHO-5 (0-100)',
                        data: {!! json_encode($chartRows->pluck('skor_who5')) !!},
                        borderColor: '#7A1C1C',
                        backgroundColor: 'rgba(122, 28, 28, 0.12)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 4,
                        pointBackgroundColor: '#7A1C1C'
                    }]
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: { y: { min: 0, max: 100 } }
                }
            });
        @endif
    </script>
@endsection
