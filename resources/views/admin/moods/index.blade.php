@extends('layouts.app')
@section('title', 'Master Emosi Well-Being - Diarify')

@section('content')
    <div class="header-maroon rounded-3xl p-7 text-white shadow-xl mb-6 anime-stagger">
        <div class="relative z-10">
            <h1 class="text-2xl font-extrabold">Master Label Emosi (Emotional Well-Being)</h1>
            <p class="text-sm text-red-100">Atur kategori emosi berdasarkan model Circumplex Affect (Valence & Arousal) untuk asesmen well-being dan jurnal</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="card-figma anime-stagger p-6 h-fit">
            <h2 class="font-bold text-maroon mb-1">Tambah Label Emosi</h2>
            <p class="text-[11px] text-gray-500 mb-4">Ketik nama emosi (misal: <strong>sedih</strong>, <strong>senang</strong>, <strong>cemas</strong>), emoji akan muncul otomatis!</p>

            <form action="{{ route('admin.moods.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold mb-1">Nama Emosi</label>
                    <input type="text" name="nama_mood" id="namaMoodInput"
                        placeholder="Ketik: Sedih / Senang / Cemas..."
                        required
                        oninput="autoCariEmojiDariNama(this.value)"
                        class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Emoji (Otomatis)</label>
                        <div class="flex items-center gap-2">
                            <input type="text" name="emoji" id="emojiInput"
                                placeholder="😊 atau ketik kata"
                                required
                                oninput="autoCariEmojiDariInputEmoji(this.value)"
                                class="w-full px-3.5 py-2.5 rounded-xl border text-lg text-center bg-maroon-soft/40 focus:outline-none focus:border-maroon">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Warna Badge</label>
                        <input type="color" name="warna_badge" id="warnaBadgeInput" value="#7A1C1C" class="w-full h-11 rounded-xl border cursor-pointer">
                    </div>
                </div>

                <!-- Pilihan Alternatif Emoji Otomatis jika ada lebih dari 1 kecocokan -->
                <div id="emojiSuggestionBox" class="hidden p-2.5 rounded-xl bg-gray-50 border border-gray-200">
                    <p class="text-[10px] font-bold text-gray-500 mb-1.5" id="emojiSuggestionLabel">Emoji otomatis ditemukan:</p>
                    <div id="emojiSuggestionList" class="flex flex-wrap gap-1.5"></div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Valence (Muatan)</label>
                        <select name="valence" id="valenceSelect" class="w-full px-3 py-2.5 rounded-xl border text-xs">
                            <option value="positif">Positif</option>
                            <option value="netral">Netral</option>
                            <option value="negatif">Negatif</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Arousal (Energi)</label>
                        <select name="arousal" id="arousalSelect" class="w-full px-3 py-2.5 rounded-xl border text-xs">
                            <option value="tinggi">Tinggi</option>
                            <option value="sedang" selected>Sedang</option>
                            <option value="rendah">Rendah</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold mb-1">Deskripsi Singkat</label>
                    <input type="text" name="deskripsi_emosi" id="deskripsiEmosiInput" placeholder="Keterangan kondisi emosi" class="w-full px-3.5 py-2.5 rounded-xl border text-sm">
                </div>

                <button type="submit" class="btn-shimmer spring-press w-full py-2.5 rounded-xl bg-maroon text-white font-bold text-xs shadow-md">
                    Simpan Emosi
                </button>
            </form>
        </div>

        <div class="md:col-span-2 card-figma anime-stagger p-6">
            <h2 class="font-bold text-gray-800 mb-4">Daftar Kategori Emosi Well-Being</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($moods as $m)
                    <div class="p-4 rounded-2xl border text-center bg-gray-50/70 flex flex-col justify-between">
                        <div>
                            <span class="text-4xl">{{ $m->emoji }}</span>
                            <p class="font-bold text-sm mt-2 text-gray-800">{{ $m->nama_mood }}</p>
                            <div class="flex justify-center gap-1 mt-1.5">
                                <span class="text-[10px] px-2 py-0.5 rounded-full font-bold {{ $m->valence === 'positif' ? 'bg-emerald-50 text-emerald-700' : ($m->valence === 'negatif' ? 'bg-rose-50 text-rose-700' : 'bg-gray-100 text-gray-700') }}">
                                    {{ ucfirst($m->valence) }}
                                </span>
                                <span class="text-[10px] px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 font-bold">
                                    Energi {{ ucfirst($m->arousal) }}
                                </span>
                            </div>
                            @if($m->deskripsi_emosi)
                                <p class="text-[11px] text-gray-500 mt-2">{{ $m->deskripsi_emosi }}</p>
                            @endif
                            <p class="text-[11px] text-gray-400 mt-2">
                                {{ $m->jurnal_count }} jurnal • {{ $m->asesmen_wellbeing_count }} asesmen
                            </p>
                        </div>
                        <form action="{{ route('admin.moods.destroy', $m->id) }}" method="POST" class="mt-3" onsubmit="return confirm('Hapus label emosi ini?')">
                            @csrf @method('DELETE')
                            <button class="text-[11px] text-red-500 hover:underline">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        const KAMUS_EMOJI = [
            { keys: ['sedih', 'murung', 'duka', 'pilu', 'galau'], emojis: ['😢', '😔', '😭', '😞'], valence: 'negatif', arousal: 'rendah', color: '#4B5563', desc: 'Perasaan sedih, murung, atau kehilangan semangat.' },
            { keys: ['nangis', 'menangis', 'terisak'], emojis: ['😭', '😢', '😿'], valence: 'negatif', arousal: 'tinggi', color: '#3B82F6', desc: 'Emosi sedih yang kuat hingga menangis.' },
            { keys: ['kecewa', 'patah', 'hancur'], emojis: ['😞', '😔', '💔'], valence: 'negatif', arousal: 'rendah', color: '#6B7280', desc: 'Kecewa terhadap hasil atau keadaan.' },
            { keys: ['senang', 'gembira', 'ceria', 'happy'], emojis: ['😄', '😊', '🥳', '😁'], valence: 'positif', arousal: 'tinggi', color: '#16A34A', desc: 'Ceria, senang, dan penuh energi positif.' },
            { keys: ['bahagia', 'sukacita'], emojis: ['😁', '🥰', '😄', '✨'], valence: 'positif', arousal: 'tinggi', color: '#15803D', desc: 'Bahagia dan puas dengan hari ini.' },
            { keys: ['bangga', 'keren', 'juara', 'sukses', 'berhasil'], emojis: ['🤩', '🏆', '🥳', '💪'], valence: 'positif', arousal: 'tinggi', color: '#D97706', desc: 'Bangga atas pencapaian dan usaha diri sendiri.' },
            { keys: ['semangat', 'antusias', 'termotivasi', 'motivasi'], emojis: ['🔥', '⚡', '🤩', '💪'], valence: 'positif', arousal: 'tinggi', color: '#EA580C', desc: 'Bersemangat dan antusias menjalani aktivitas.' },
            { keys: ['tenang', 'damai', 'rileks', 'santai', 'nyaman', 'adem'], emojis: ['😌', '🕊️', '🙂', '🌿'], valence: 'positif', arousal: 'rendah', color: '#2563EB', desc: 'Hati tenang, rileks, stabil, dan fokus.' },
            { keys: ['syukur', 'bersyukur', 'terharu', 'lega'], emojis: ['🥹', '🙏', '😌', '💖'], valence: 'positif', arousal: 'sedang', color: '#059669', desc: 'Penuh rasa syukur, lega, dan haru yang hangat.' },
            { keys: ['cinta', 'sayang', 'kasih'], emojis: ['🥰', '❤️', '😍'], valence: 'positif', arousal: 'sedang', color: '#E11D48', desc: 'Penuh kasih sayang dan kehangatan.' },
            { keys: ['optimis', 'yakin', 'percaya diri', 'pede', 'harapan'], emojis: ['🌟', '😎', '✨', '💪'], valence: 'positif', arousal: 'tinggi', color: '#0D9488', desc: 'Percaya diri dan optimis menatap target.' },
            { keys: ['lelah', 'capek', 'cape', 'letih', 'burnout', 'penat', 'tepar'], emojis: ['😴', '🥱', '😮‍💨', '🫠'], valence: 'negatif', arousal: 'rendah', color: '#D97706', desc: 'Kelelahan fisik atau mental dan butuh istirahat.' },
            { keys: ['ngantuk', 'mengantuk', 'tidur'], emojis: ['🥱', '😴', '😪'], valence: 'netral', arousal: 'rendah', color: '#64748B', desc: 'Mengantuk dan energi tubuh menurun.' },
            { keys: ['cemas', 'khawatir', 'gelisah', 'overthinking', 'gugup', 'deg-degan'], emojis: ['😰', '😟', '😬', '😥'], valence: 'negatif', arousal: 'tinggi', color: '#DC2626', desc: 'Khawatir, gelisah, atau tertekan pikiran.' },
            { keys: ['takut', 'panik', 'ngeri'], emojis: ['😨', '😱', '😰'], valence: 'negatif', arousal: 'tinggi', color: '#B91C1C', desc: 'Merasa takut atau panik menghadapi situasi.' },
            { keys: ['stres', 'stress', 'tertekan', 'kewalahan', 'pusing'], emojis: ['😫', '🤯', '😣', '😵‍💫'], valence: 'negatif', arousal: 'tinggi', color: '#991B1B', desc: 'Tertekan oleh beban tugas atau masalah.' },
            { keys: ['marah', 'kesal', 'sebel', 'jengkel', 'emosi', 'bete', 'frustrasi'], emojis: ['😤', '😠', '😡', '🤬'], valence: 'negatif', arousal: 'tinggi', color: '#7F1D1D', desc: 'Frustrasi, jengkel, atau amarah yang memuncak.' },
            { keys: ['bosan', 'jenuh', 'malas', 'mager'], emojis: ['😒', '😑', '🥱', '😶'], valence: 'negatif', arousal: 'rendah', color: '#78716C', desc: 'Bosan, jenuh, atau kurang bergairah.' },
            { keys: ['bingung', 'ragu', 'bimbang'], emojis: ['😕', '🤔', '😵‍💫', '🫤'], valence: 'netral', arousal: 'sedang', color: '#6366F1', desc: 'Merasa bingung atau ragu mengambil keputusan.' },
            { keys: ['kaget', 'terkejut', 'syok'], emojis: ['😲', '😮', '😳'], valence: 'netral', arousal: 'tinggi', color: '#F59E0B', desc: 'Terkejut oleh hal yang tidak terduga.' },
            { keys: ['malu', 'canggung'], emojis: ['😳', '🫣', '😅'], valence: 'netral', arousal: 'sedang', color: '#EC4899', desc: 'Merasa malu atau canggung.' },
            { keys: ['kesepian', 'hampa', 'sendiri', 'kosong'], emojis: ['😶‍🌫️', '😔', '🫂'], valence: 'negatif', arousal: 'rendah', color: '#475569', desc: 'Merasa sepi atau membutuhkan teman bicara.' },
            { keys: ['sakit', 'kurang sehat', 'demam', 'mual'], emojis: ['🤒', '🤕', '😷'], valence: 'negatif', arousal: 'rendah', color: '#0284C7', desc: 'Kondisi fisik kurang fit atau sedang sakit.' },
            { keys: ['netral', 'biasa'], emojis: ['😐', '🙂', '😶'], valence: 'netral', arousal: 'sedang', color: '#6B7280', desc: 'Perasaan biasa saja atau netral.' }
        ];

        function cariKecocokanEmosi(teks) {
            const q = teks.trim().toLowerCase();
            if (!q) return null;

            // 1. Exact or substring match
            for (const item of KAMUS_EMOJI) {
                if (item.keys.some(k => q === k || q.includes(k))) {
                    return item;
                }
            }

            // 2. Prefix match (saat user baru mengetik misalnya "sed" -> "sedih")
            if (q.length >= 2) {
                for (const item of KAMUS_EMOJI) {
                    if (item.keys.some(k => k.startsWith(q))) {
                        return item;
                    }
                }
            }

            return null;
        }

        function tampilkanSaranEmoji(match) {
            const box = document.getElementById('emojiSuggestionBox');
            const list = document.getElementById('emojiSuggestionList');
            const emojiInput = document.getElementById('emojiInput');

            if (!match) {
                box.classList.add('hidden');
                return;
            }

            list.innerHTML = '';
            match.emojis.forEach((em, idx) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = em;
                btn.className = 'text-xl px-2.5 py-1 rounded-lg border bg-white hover:border-maroon transition ' +
                    (idx === 0 ? 'border-maroon ring-1 ring-maroon/30' : 'border-gray-200');
                btn.onclick = () => {
                    emojiInput.value = em;
                };
                list.appendChild(btn);
            });
            box.classList.remove('hidden');
        }

        function autoCariEmojiDariNama(val) {
            const match = cariKecocokanEmosi(val);
            if (!match) {
                document.getElementById('emojiSuggestionBox').classList.add('hidden');
                return;
            }

            document.getElementById('emojiInput').value = match.emojis[0];
            document.getElementById('valenceSelect').value = match.valence;
            document.getElementById('arousalSelect').value = match.arousal;
            document.getElementById('warnaBadgeInput').value = match.color;

            const descBox = document.getElementById('deskripsiEmosiInput');
            if (!descBox.dataset.manualEdited) {
                descBox.value = match.desc;
            }

            tampilkanSaranEmoji(match);
        }

        function autoCariEmojiDariInputEmoji(val) {
            // Jika user mengetik kata (huruf) langsung di kolom Emoji, misal "sedih", ubah otomatis jadi emoji!
            if (/[a-zA-Z]{2,}/.test(val)) {
                const match = cariKecocokanEmosi(val);
                if (match) {
                    document.getElementById('emojiInput').value = match.emojis[0];
                    if (!document.getElementById('namaMoodInput').value.trim()) {
                        const kata = val.trim();
                        document.getElementById('namaMoodInput').value = kata.charAt(0).toUpperCase() + kata.slice(1);
                    }
                    document.getElementById('valenceSelect').value = match.valence;
                    document.getElementById('arousalSelect').value = match.arousal;
                    document.getElementById('warnaBadgeInput').value = match.color;
                    tampilkanSaranEmoji(match);
                }
            }
        }

        document.getElementById('deskripsiEmosiInput')?.addEventListener('input', function () {
            this.dataset.manualEdited = this.value.trim() !== '' ? '1' : '';
        });
    </script>
@endsection
