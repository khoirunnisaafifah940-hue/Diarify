<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun Baru - Diarify</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#F8F6F6] flex items-center justify-center p-6 font-['Plus_Jakarta_Sans']">

    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl overflow-hidden grid grid-cols-1 md:grid-cols-2 border border-[#EFE6E6]">
        <div class="bg-[#7A1C1C] text-white p-10 flex flex-col justify-center items-center text-center">
            <div class="w-20 h-20 rounded-full bg-white text-[#7A1C1C] flex items-center justify-center text-3xl font-extrabold shadow-lg mb-6">
                👤
            </div>
            <h1 class="text-2xl font-extrabold mb-2">Buat akun baru</h1>
            <p class="text-red-100 text-sm max-w-xs">
                Gabung dan mulai kelola harimu di Diarify sekarang juga.
            </p>
        </div>

        <div class="p-10 flex flex-col justify-center">
            <h2 class="text-2xl font-bold text-gray-800 mb-1">Daftar Akun</h2>
            <p class="text-sm text-gray-500 mb-6">Lengkapi data dirimu di bawah ini</p>

            @if($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan Nama" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#7A1C1C]">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Nama@gmail.com" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#7A1C1C]">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Password</label>
                    <input type="password" name="password" placeholder="Minimal 8 karakter" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:outline-none focus:border-[#7A1C1C]">
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-[#7A1C1C] hover:bg-[#5E1313] text-white font-bold text-sm shadow-md transition">
                    Daftar
                </button>
            </form>

            <div class="mt-6 text-center text-xs text-gray-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-[#7A1C1C] font-bold hover:underline">Masuk</a>
            </div>
        </div>
    </div>

</body>
</html>
