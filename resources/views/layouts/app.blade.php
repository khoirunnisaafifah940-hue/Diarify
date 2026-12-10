<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Diarify - Jurnal, Tugas & Acara')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.2/anime.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        maroon: {
                            DEFAULT: '#7A1C1C',
                            dark: '#5E1313',
                            light: '#9B2C2C',
                            soft: '#FDF2F2',
                            border: '#E8C5C5',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #F7F4F4;
            background-image:
                radial-gradient(at 10% 10%, rgba(122, 28, 28, 0.04) 0px, transparent 50%),
                radial-gradient(at 90% 90%, rgba(244, 194, 194, 0.14) 0px, transparent 50%);
            color: #1F2937;
            overflow-x: hidden;
        }
        /* 21st.dev + Dribbble Bento Surface */
        .card-figma {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(122, 28, 28, 0.10);
            border-radius: 22px;
            box-shadow: 0 8px 28px -6px rgba(122, 28, 28, 0.06), 0 1px 2px rgba(0,0,0,0.03);
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
            will-change: transform, opacity;
        }
        .card-figma:hover {
            border-color: rgba(122, 28, 28, 0.24);
            box-shadow: 0 18px 36px -10px rgba(122, 28, 28, 0.13);
        }
        /* Header Maroon with 21st.dev Ambient Mesh Glow */
        .header-maroon {
            background: linear-gradient(135deg, #7A1C1C 0%, #581111 65%, #3F0A0A 100%);
            position: relative;
            overflow: hidden;
        }
        .header-maroon::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -10%;
            width: 340px;
            height: 340px;
            background: radial-gradient(circle, rgba(255, 196, 196, 0.22) 0%, transparent 70%);
            pointer-events: none;
            animation: ambientFloat 7s ease-in-out infinite alternate;
        }
        @keyframes ambientFloat {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-25px, 20px) scale(1.12); }
        }
        /* 21st.dev Shimmer Sweep Button */
        .btn-shimmer {
            position: relative;
            overflow: hidden;
        }
        .btn-shimmer::after {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 70%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.45), transparent);
            transform: skewX(-22deg);
            animation: shimmerSweep 3.4s infinite;
        }
        @keyframes shimmerSweep {
            0%, 55% { left: -120%; }
            100% { left: 160%; }
        }
        /* Anime.js SVG Stroke Draw Helper */
        .svg-draw-ring {
            stroke-linecap: round;
            transform: rotate(-90deg);
            transform-origin: 50% 50%;
        }
        /* Scroll-linked reveal initial state */
        .scroll-reveal {
            opacity: 0;
            transform: translateY(22px) scale(0.98);
        }
    </style>
</head>
<body class="min-h-screen flex">

    <!-- Sidebar Desktop -->
    <aside class="w-64 header-maroon text-white flex flex-col justify-between min-h-screen sticky top-0 shadow-2xl z-30">
        <div class="relative z-10">
            <div class="p-6 border-b border-white/15 flex items-center gap-3">
                <div id="brandLogoCube" class="w-10 h-10 rounded-xl bg-white text-maroon flex items-center justify-center font-extrabold text-xl shadow-md cursor-pointer select-none">
                    D
                </div>
                <div>
                    <h1 class="font-bold text-xl tracking-tight">Diarify</h1>
                    <p class="text-[11px] text-red-200 tracking-wide">Daily Planner & Journal</p>
                </div>
            </div>

            <nav class="p-4 space-y-1.5 mt-2">
                @if(Auth::user()->role === 'user')
                    <a href="{{ route('user.dashboard') }}" class="nav-spring flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('user.dashboard') ? 'bg-white text-maroon font-bold shadow-md' : 'text-red-100 hover:bg-white/10' }}">
                        <span>🏠</span> Beranda
                    </a>
                    <a href="{{ route('user.tugas.index') }}" class="nav-spring flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('user.tugas.*') ? 'bg-white text-maroon font-bold shadow-md' : 'text-red-100 hover:bg-white/10' }}">
                        <span>✅</span> Tugas Saya
                    </a>
                    <a href="{{ route('user.wellbeing.index') }}" class="nav-spring flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('user.wellbeing.*') ? 'bg-white text-maroon font-bold shadow-md' : 'text-red-100 hover:bg-white/10' }}">
                        <span>🧠</span> Emotional Well-Being
                    </a>
                    <a href="{{ route('user.jurnal.index') }}" class="nav-spring flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('user.jurnal.*') ? 'bg-white text-maroon font-bold shadow-md' : 'text-red-100 hover:bg-white/10' }}">
                        <span>📔</span> Jurnal Saya
                    </a>
                    <a href="{{ route('user.acara.index') }}" class="nav-spring flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('user.acara.*') ? 'bg-white text-maroon font-bold shadow-md' : 'text-red-100 hover:bg-white/10' }}">
                        <span>📅</span> Acara
                    </a>
                    <a href="{{ route('user.kategori.index') }}" class="nav-spring flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('user.kategori.*') ? 'bg-white text-maroon font-bold shadow-md' : 'text-red-100 hover:bg-white/10' }}">
                        <span>🏷️</span> Kategori
                    </a>
                @else
                    <a href="{{ route('admin.dashboard') }}" class="nav-spring flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-white text-maroon font-bold shadow-md' : 'text-red-100 hover:bg-white/10' }}">
                        <span>📊</span> Dashboard Guru
                    </a>
                    <a href="{{ route('admin.tugas.index') }}" class="nav-spring flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('admin.tugas.*') ? 'bg-white text-maroon font-bold shadow-md' : 'text-red-100 hover:bg-white/10' }}">
                        <span>📚</span> Tugas Sekolah
                    </a>
                    <a href="{{ route('admin.wellbeing.index') }}" class="nav-spring flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('admin.wellbeing.*') ? 'bg-white text-maroon font-bold shadow-md' : 'text-red-100 hover:bg-white/10' }}">
                        <span>🧠</span> Well-Being Siswa
                    </a>
                    <a href="{{ route('admin.moods.index') }}" class="nav-spring flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('admin.moods.*') ? 'bg-white text-maroon font-bold shadow-md' : 'text-red-100 hover:bg-white/10' }}">
                        <span>🎭</span> Master Emosi
                    </a>
                @endif
            </nav>
        </div>

        <div class="p-4 border-t border-white/15 relative z-10">
            <div class="flex items-center gap-3 px-3 py-2 mb-3 rounded-xl bg-white/5">
                <div class="w-9 h-9 rounded-full bg-white text-maroon flex items-center justify-center font-extrabold shadow-sm">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-semibold truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-red-200 uppercase tracking-wider">
                        {{ Auth::user()->role === 'admin' ? 'Guru / Admin' : 'Siswa' }}
                    </p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="spring-press w-full py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-sm font-semibold transition">
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 md:p-8 max-w-7xl mx-auto">
        @if(session('success'))
            <div class="anime-banner mb-6 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex justify-between items-center shadow-sm">
                <span> {{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-600 font-bold text-lg leading-none">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="anime-banner mb-6 px-4 py-3 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm shadow-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Global Anime.js + Motion.dev Spring Physics Choreography -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof anime === 'undefined') {
                document.querySelectorAll('.scroll-reveal, .anime-stagger').forEach(el => {
                    el.style.opacity = '1';
                    el.style.transform = 'none';
                });
                return;
            }

            // 1. Anime.js Logo Spring Spin on Click (like animejs.com interactive logo)
            const logo = document.getElementById('brandLogoCube');
            if (logo) {
                logo.addEventListener('click', () => {
                    anime({
                        targets: logo,
                        rotate: '+=360',
                        scale: [1, 1.2, 1],
                        duration: 750,
                        easing: 'spring(1, 80, 10, 0)'
                    });
                });
            }

            // 2. Staggered Entrance for Bento Cards (.anime-stagger)
            const staggerCards = document.querySelectorAll('.anime-stagger');
            if (staggerCards.length > 0) {
                anime({
                    targets: staggerCards,
                    opacity: [0, 1],
                    translateY: [24, 0],
                    scale: [0.97, 1],
                    delay: anime.stagger(75, { start: 80 }),
                    duration: 700,
                    easing: 'easeOutExpo',
                    complete: () => {
                        staggerCards.forEach(el => {
                            el.style.opacity = '1';
                        });
                    }
                });
            }

            // 3. Scroll-Linked IntersectionObserver Reveal (animejs.com scroll feel)
            const revealEls = document.querySelectorAll('.scroll-reveal');
            if (revealEls.length > 0) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            anime({
                                targets: entry.target,
                                opacity: [0, 1],
                                translateY: [24, 0],
                                scale: [0.98, 1],
                                duration: 680,
                                easing: 'easeOutCubic'
                            });
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });
                revealEls.forEach(el => observer.observe(el));
            }

            // 4. Anime.js Number Counter (.anime-counter)
            document.querySelectorAll('.anime-counter').forEach(el => {
                const targetVal = parseInt(el.dataset.target || el.textContent, 10) || 0;
                const suffix = el.dataset.suffix || '';
                const obj = { val: 0 };
                anime({
                    targets: obj,
                    val: targetVal,
                    round: 1,
                    duration: 1100,
                    delay: 180,
                    easing: 'easeOutExpo',
                    update: () => {
                        el.textContent = obj.val + suffix;
                    }
                });
            });

            // 5. Anime.js SVG Ring Stroke Draw (.svg-draw-ring)
            document.querySelectorAll('.svg-draw-ring').forEach(circle => {
                const radius = circle.r.baseVal.value;
                const circumference = 2 * Math.PI * radius;
                const percent = parseFloat(circle.dataset.percent || 0);
                const offset = circumference - (percent / 100) * circumference;

                circle.style.strokeDasharray = `${circumference} ${circumference}`;
                circle.style.strokeDashoffset = circumference;

                anime({
                    targets: circle,
                    strokeDashoffset: [circumference, offset],
                    duration: 1300,
                    delay: 220,
                    easing: 'easeOutQuart'
                });
            });

            // 6. Motion.dev-Style Spring Hover & Press Physics
            document.querySelectorAll('.motion-card').forEach(card => {
                card.addEventListener('mouseenter', () => {
                    anime.remove(card);
                    anime({
                        targets: card,
                        opacity: 1,
                        translateY: -5,
                        scale: 1.012,
                        duration: 420,
                        easing: 'spring(1, 90, 12, 0)'
                    });
                });
                card.addEventListener('mouseleave', () => {
                    anime.remove(card);
                    anime({
                        targets: card,
                        opacity: 1,
                        translateY: 0,
                        scale: 1,
                        duration: 480,
                        easing: 'spring(1, 80, 14, 0)'
                    });
                });
            });

            document.querySelectorAll('.spring-press, .nav-spring').forEach(btn => {
                btn.addEventListener('mousedown', () => {
                    anime.remove(btn);
                    anime({ targets: btn, opacity: 1, scale: 0.95, duration: 150, easing: 'easeOutQuad' });
                });
                btn.addEventListener('mouseup', () => {
                    anime.remove(btn);
                    anime({ targets: btn, opacity: 1, scale: 1, duration: 350, easing: 'spring(1, 100, 10, 0)' });
                });
                btn.addEventListener('mouseleave', () => {
                    anime.remove(btn);
                    anime({ targets: btn, opacity: 1, scale: 1, duration: 300, easing: 'easeOutQuad' });
                });
            });
        });

        // Elastic Modal Helper
        function openElasticModal(id) {
            const overlay = document.getElementById(id);
            if (!overlay) return;
            overlay.classList.remove('hidden');
            const box = overlay.querySelector('.modal-box');
            if (box && typeof anime !== 'undefined') {
                anime({
                    targets: box,
                    opacity: [0, 1],
                    scale: [0.88, 1],
                    translateY: [18, 0],
                    duration: 460,
                    easing: 'spring(1, 85, 11, 0)'
                });
            }
        }

        function closeElasticModal(id) {
            const overlay = document.getElementById(id);
            if (!overlay) return;
            const box = overlay.querySelector('.modal-box');
            if (box && typeof anime !== 'undefined') {
                anime({
                    targets: box,
                    opacity: [1, 0],
                    scale: [1, 0.92],
                    duration: 180,
                    easing: 'easeInQuad',
                    complete: () => overlay.classList.add('hidden')
                });
            } else {
                overlay.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
