@extends('layouts.app')
@section('title', 'Jadwal Acara - Diarify')

@section('content')
    <div class="header-maroon rounded-3xl p-7 text-white shadow-xl mb-6 flex justify-between items-center anime-stagger">
        <div class="relative z-10">
            <h1 class="text-2xl font-extrabold tracking-tight">Acara</h1>
            <p class="text-sm text-red-100 mt-0.5">Jadwal kegiatan mendatang beserta pengingat otomatis</p>
        </div>

        <button onclick="openElasticModal('modalTambahAcara')" class="btn-shimmer spring-press relative z-10 px-5 py-2.5 rounded-xl bg-white text-maroon font-extrabold text-xs shadow-md hover:bg-red-50 transition">
            + Tambah Acara
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($acaras as $acara)
            <div class="card-figma motion-card anime-stagger p-5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-maroon text-white flex flex-col items-center justify-center font-extrabold shrink-0 shadow-md">
                        <span class="text-lg leading-none">{{ $acara->waktu_mulai->format('d') }}</span>
                        <span class="text-[10px] uppercase mt-0.5">{{ $acara->waktu_mulai->format('M') }}</span>
                    </div>

                    <div>
                        <h3 class="font-bold text-gray-800">{{ $acara->nama_acara }}</h3>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Tanggal: {{ $acara->waktu_mulai->format('l, d F Y') }} ({{ $acara->waktu_mulai->format('H:i') }} - {{ $acara->waktu_selesai->format('H:i') }})
                        </p>
                        <div class="flex items-center gap-2 mt-1.5">
                            <span class="text-[10px] px-2.5 py-0.5 rounded-full text-white font-semibold" style="background: {{ $acara->kategori->warna_label }}">
                                {{ $acara->kategori->nama_kategori }}
                            </span>
                            <span class="text-[11px] text-gray-500">📍 {{ $acara->lokasi }}</span>
                        </div>
                    </div>
                </div>

                <form action="{{ route('user.acara.destroy', $acara->id) }}" method="POST" onsubmit="return confirm('Hapus acara ini?')">
                    @csrf @method('DELETE')
                    <button class="text-xs text-red-500 font-semibold hover:underline">Hapus</button>
                </form>
            </div>
        @empty
            <div class="col-span-2 card-figma anime-stagger p-10 text-center text-gray-400">
                Belum ada jadwal acara mendatang.
            </div>
        @endforelse
    </div>

    <div id="modalTambahAcara" class="hidden fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 z-50">
        <div class="modal-box bg-white rounded-3xl max-w-lg w-full p-7 shadow-2xl border border-maroon-border">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-extrabold text-maroon">Tambah Jadwal Acara</h2>
                <button onclick="closeElasticModal('modalTambahAcara')" class="text-gray-400 hover:text-maroon text-2xl font-bold leading-none">&times;</button>
            </div>

            <form action="{{ route('user.acara.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold mb-1">Nama Acara</label>
                    <input type="text" name="nama_acara" required class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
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
                        <label class="block text-xs font-bold mb-1">Lokasi</label>
                        <input type="text" name="lokasi" placeholder="Contoh: Sekolah / Rumah" class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Waktu Mulai</label>
                        <input type="datetime-local" name="waktu_mulai" required class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Waktu Selesai</label>
                        <input type="datetime-local" name="waktu_selesai" required class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
                    </div>
                </div>

                <button type="submit" class="btn-shimmer spring-press w-full py-3 rounded-xl bg-maroon text-white font-bold text-sm hover:bg-maroon-dark transition shadow-md">
                    Simpan Acara
                </button>
            </form>
        </div>
    </div>
@endsection
