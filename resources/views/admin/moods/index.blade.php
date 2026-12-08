@extends('layouts.app')
@section('title', 'Master Moods - Diarify')

@section('content')
    <div class="header-maroon rounded-3xl p-7 text-white shadow-lg mb-6">
        <h1 class="text-2xl font-extrabold">Kelola Master Moods</h1>
        <p class="text-sm text-red-100">Atur pilihan emoji suasana hati untuk catatan jurnal pengguna</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="card-figma p-6 h-fit">
            <h2 class="font-bold text-maroon mb-4">Tambah Mood Baru</h2>
            <form action="{{ route('admin.moods.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold mb-1">Nama Mood</label>
                    <input type="text" name="nama_mood" placeholder="Misal: Semangat" required class="w-full px-3.5 py-2.5 rounded-xl border text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Emoji</label>
                    <input type="text" name="emoji" placeholder="🔥" required class="w-full px-3.5 py-2.5 rounded-xl border text-sm">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-maroon text-white font-bold text-xs">Simpan Mood</button>
            </form>
        </div>

        <div class="md:col-span-2 card-figma p-6">
            <h2 class="font-bold text-gray-800 mb-4">Daftar Emoji Mood</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @foreach($moods as $m)
                    <div class="p-4 rounded-2xl border text-center bg-gray-50/50">
                        <span class="text-4xl">{{ $m->emoji }}</span>
                        <p class="font-bold text-sm mt-2">{{ $m->nama_mood }}</p>
                        <p class="text-[11px] text-gray-500">Dipakai di {{ $m->jurnal_count }} jurnal</p>
                        <form action="{{ route('admin.moods.destroy', $m->id) }}" method="POST" class="mt-2" onsubmit="return confirm('Hapus mood ini?')">
                            @csrf @method('DELETE')
                            <button class="text-[11px] text-red-500 hover:underline">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
