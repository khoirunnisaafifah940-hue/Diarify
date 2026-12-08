@extends('layouts.app')
@section('title', 'Kategori Kustom - Diarify')

@section('content')
    <div class="header-maroon rounded-3xl p-7 text-white shadow-xl mb-6 anime-stagger">
        <div class="relative z-10">
            <h1 class="text-2xl font-extrabold tracking-tight">Kategori Kustom</h1>
            <p class="text-sm text-red-100 mt-0.5">Kelompokkan tugas dan jadwal acaramu dengan warna label pilihan</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="card-figma motion-card anime-stagger p-6">
            <h2 class="font-bold text-maroon mb-4">Tambah Kategori</h2>
            <form action="{{ route('user.kategori.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold mb-1">Nama Kategori</label>
                    <input type="text" name="nama_kategori" placeholder="Misal: Lomba / Ekskul" required class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Warna Label</label>
                    <input type="color" name="warna_label" value="#7A1C1C" class="w-full h-10 rounded-xl border cursor-pointer">
                </div>
                <button type="submit" class="btn-shimmer spring-press w-full py-2.5 rounded-xl bg-maroon text-white font-bold text-xs shadow-md">Simpan</button>
            </form>
        </div>

        <div class="md:col-span-2 card-figma anime-stagger p-6">
            <h2 class="font-bold text-gray-800 mb-4">Daftar Kategori Saya</h2>
            <div class="space-y-3">
                @foreach($kategoris as $kat)
                    <div class="motion-card p-4 rounded-2xl border border-gray-100 bg-gray-50/60 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <span class="w-4 h-4 rounded-full shadow-xs" style="background: {{ $kat->warna_label }}"></span>
                            <div>
                                <p class="font-bold text-sm text-gray-800">{{ $kat->nama_kategori }}</p>
                                <p class="text-xs text-gray-500">{{ $kat->tugas_count }} Tugas • {{ $kat->acara_count }} Acara</p>
                            </div>
                        </div>
                        <form action="{{ route('user.kategori.destroy', $kat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-red-500 font-semibold hover:underline">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
