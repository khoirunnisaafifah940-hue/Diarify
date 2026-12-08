<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Diarify</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.2/anime.min.js"></script>
    <style>
        .grid-tile {
            border: 1px solid rgba(255, 255, 255, 0.055);
            background-color: rgba(255, 255, 255, 0.0);
            transition: background-color 0.2s ease;
            will-change: transform, opacity;
        }
        .grid-tile:hover {
            background-color: rgba(255, 255, 255, 0.12);
        }
    </style>
</head>
<body class="min-h-screen w-full bg-white text-zinc-900 font-['Plus_Jakarta_Sans'] overflow-x-hidden">

    <div class="min-h-screen w-full grid grid-cols-1 lg:grid-cols-12">

        <!-- Panel Kiri: Full-Height Maroon + Anime.js Interactive Stagger Grid -->
        <div id="leftStage" class="lg:col-span-6 bg-[#6E1919] text-white p-10 md:p-14 flex flex-col justify-between relative overflow-hidden select-none">

            <!-- Anime.js Interactive Grid Matrix (Full Background) -->
            <div id="animeGridMatrix" class="absolute inset-0 grid grid-cols-10 grid-rows-8 z-0"></div>

            <!-- Radial Vignette supaya teks tetap tajam & mudah dibaca -->
            <div class="absolute inset-0 bg-gradient-to-t from-[#4A0E0E]/90 via-[#6E1919]/45 to-[#4A0E0E]/75 pointer-events-none z-0"></div>

            <!-- Top Brand Bar -->
            <div class="flex items-center justify-between relative z-10 fade-up pointer-events-none">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-white text-[#6E1919] flex items-center justify-center font-extrabold text-base tracking-tighter">
                        D.
                    </div>
                    <span class="font-bold text-lg tracking-tight">Diarify</span>
                </div>
                <span class="text-[11px] uppercase tracking-[0.2em] text-red-200/70 font-medium">
                    Arahkan kursor ke grid
                </span>
            </div>

            <!-- Centerpiece: Kinetic SVG + Editorial Headline -->
            <div class="my-10 relative z-10 pointer-events-none">
                <div class="fade-up mb-7">
                    <svg class="w-28 h-28" viewBox="0 0 140 140" fill="none">
                        <circle cx="70" cy="70" r="58" stroke="rgba(255,255,255,0.16)" stroke-width="1" />
                        <circle class="orbit-dash" cx="70" cy="70" r="58" stroke="#F5D0C5" stroke-width="1.5" stroke-dasharray="80 290" />
                        <rect class="spin-slow" x="34" y="34" width="72" height="72" rx="16" stroke="rgba(255,255,255,0.32)" stroke-width="1.2" />
                        <rect class="spin-rev" x="46" y="46" width="48" height="48" rx="11" stroke="#FDE68A" stroke-width="1.2" />
                        <circle id="pulseCore" cx="70" cy="70" r="4.5" fill="#FFFFFF" />
                    </svg>
                </div>

                <h2 class="fade-up text-3xl xl:text-4xl font-extrabold tracking-tight leading-[1.18] max-w-md">
                    Catat, atur, dan selesaikan agenda harianmu.
                </h2>
                <p class="fade-up text-sm text-red-100/80 mt-3.5 leading-relaxed max-w-md">
                    Satu ruang kerja terpadu untuk refleksi harian, daftar tugas terstruktur, dan jadwal kegiatan.
                </p>

                <!-- 3 Pilar Minimalis Tanpa Emoji -->
                <div class="fade-up grid grid-cols-3 gap-4 mt-8 pt-6 border-t border-white/15 max-w-md">
                    <div>
                        <p class="text-[10px] font-bold tracking-widest text-amber-200/80 uppercase">01</p>
                        <p class="text-xs font-bold text-white mt-0.5">Jurnal Harian</p>
                        <p class="text-[11px] text-red-200/70 mt-0.5">Pelacak mood</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold tracking-widest text-amber-200/80 uppercase">02</p>
                        <p class="text-xs font-bold text-white mt-0.5">Daftar Tugas</p>
                        <p class="text-[11px] text-red-200/70 mt-0.5">Checklist bertahap</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold tracking-widest text-amber-200/80 uppercase">03</p>
                        <p class="text-xs font-bold text-white mt-0.5">Jadwal Acara</p>
                        <p class="text-[11px] text-red-200/70 mt-0.5">Pengingat otomatis</p>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="relative z-10 fade-up text-xs text-red-200/65 flex items-center justify-between pointer-events-none">
                <span>Diarify Workspace</span>
                <span>{{ now()->format('Y') }}</span>
            </div>
        </div>

        <!-- Panel Kanan: Full-Height Form Bersih -->
        <div class="lg:col-span-6 bg-white px-8 py-12 md:px-20 lg:px-24 flex flex-col justify-center">
            <div class="w-full max-w-md mx-auto">
                <div class="fade-up mb-8">
                    <h1 class="text-2xl md:text-3xl font-extrabold text-zinc-900 tracking-tight">Masuk</h1>
                    <p class="text-sm text-zinc-500 mt-1.5">Silakan masuk menggunakan akun Diarify kamu.</p>
                </div>

                @if($errors->any())
                    <div class="mb-5 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-5 fade-up">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-2">Email</label>
                        <input id="emailInput" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required
                            class="w-full px-4 py-3 rounded-xl border border-zinc-300 bg-white text-sm text-zinc-900 transition focus:outline-none focus:border-[#6E1919] focus:ring-2 focus:ring-[#6E1919]/10">
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-xs font-semibold text-zinc-700">Kata Sandi</label>
                            <button type="button" onclick="togglePass()" id="toggleBtn" class="text-xs font-medium text-zinc-400 hover:text-[#6E1919] transition">
                                Tampilkan
                            </button>
                        </div>
                        <input id="passwordInput" type="password" name="password" placeholder="Masukkan kata sandi" required
                            class="w-full px-4 py-3 rounded-xl border border-zinc-300 bg-white text-sm text-zinc-900 transition focus:outline-none focus:border-[#6E1919] focus:ring-2 focus:ring-[#6E1919]/10">
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-[#6E1919] hover:bg-[#541111] text-white font-semibold text-sm transition active:scale-[0.99]">
                        Masuk
                    </button>
                </form>

                <p class="mt-6 text-center text-xs text-zinc-500 fade-up">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-[#6E1919] font-semibold hover:underline">Daftar sekarang</a>
                </p>


                </div>
            </div>
        </div>
    </div>

    <script>
        const COLS = 10;
        const ROWS = 8;
        let isRippling = false;

        function triggerGridRipple(originIndex) {
            if (isRippling) return;
            isRippling = true;
            anime({
                targets: '.grid-tile',
                scale: [
                    { value: 0.86, easing: 'easeOutSine', duration: 220 },
                    { value: 1, easing: 'easeInOutQuad', duration: 420 }
                ],
                backgroundColor: [
                    { value: 'rgba(255, 255, 255, 0.16)', duration: 220 },
                    { value: 'rgba(255, 255, 255, 0.0)', duration: 480 }
                ],
                delay: anime.stagger(38, { grid: [COLS, ROWS], from: originIndex }),
                complete: () => { isRippling = false; }
            });
        }

        function fillDemo(email, pass) {
            document.getElementById('emailInput').value = email;
            document.getElementById('passwordInput').value = pass;
            triggerGridRipple(44);
            anime({
                targets: '#pulseCore',
                r: [4.5, 11, 4.5],
                duration: 480,
                easing: 'easeOutExpo'
            });
        }

        function togglePass() {
            const p = document.getElementById('passwordInput');
            const b = document.getElementById('toggleBtn');
            const show = p.type === 'password';
            p.type = show ? 'text' : 'password';
            b.textContent = show ? 'Sembunyikan' : 'Tampilkan';
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Bangun 80 kotak grid interaktif Anime.js
            const matrix = document.getElementById('animeGridMatrix');
            for (let i = 0; i < COLS * ROWS; i++) {
                const tile = document.createElement('div');
                tile.className = 'grid-tile cursor-crosshair';
                tile.addEventListener('mouseenter', () => triggerGridRipple(i));
                tile.addEventListener('click', () => triggerGridRipple(i));
                matrix.appendChild(tile);
            }

            // Gelombang pembuka otomatis dari tengah
            setTimeout(() => triggerGridRipple(34), 250);

            anime({
                targets: '.fade-up',
                opacity: [0, 1],
                translateY: [14, 0],
                delay: anime.stagger(70),
                duration: 550,
                easing: 'easeOutCubic'
            });

            anime({
                targets: '.spin-slow',
                rotate: 360,
                transformOrigin: '70px 70px',
                duration: 30000,
                loop: true,
                easing: 'linear'
            });

            anime({
                targets: '.spin-rev',
                rotate: -360,
                transformOrigin: '70px 70px',
                duration: 22000,
                loop: true,
                easing: 'linear'
            });

            anime({
                targets: '.orbit-dash',
                strokeDashoffset: [0, 370],
                duration: 14000,
                loop: true,
                easing: 'linear'
            });

            // Reaksi halus saat mengetik
            ['emailInput', 'passField', 'passwordInput'].forEach(id => {
                const el = document.getElementById(id);
                if (!el) return;
                el.addEventListener('input', () => {
                    anime.remove('#pulseCore');
                    anime({
                        targets: '#pulseCore',
                        r: [4.5, 9, 4.5],
                        duration: 300,
                        easing: 'easeOutQuad'
                    });
                });
            });
        });
    </script>
</body>
</html>
