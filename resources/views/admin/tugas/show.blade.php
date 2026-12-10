@extends('layouts.app')
@section('title', 'Detail Progres Tugas - Diarify')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.tugas.index') }}" class="text-xs font-bold text-maroon hover:underline">← Kembali ke Daftar Tugas Sekolah</a>
    </div>

    <div class="header-maroon rounded-3xl p-7 text-white shadow-xl mb-6 anime-stagger">
        <div class="relative z-10">
            <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-white/20 uppercase tracking-wider">
                {{ $tugasSekolah->mata_pelajaran }}
            </span>
            <h1 class="text-2xl font-extrabold mt-2">{{ $tugasSekolah->judul_tugas }}</h1>
            <p class="text-sm text-red-100 mt-1">
                Deadline: {{ $tugasSekolah->deadline->format('l, d F Y • H:i') }} • Guru: {{ $tugasSekolah->guru->name }}
            </p>
            @if($tugasSekolah->deskripsi)
                <p class="text-xs text-red-50 mt-3 bg-white/10 p-3 rounded-xl max-w-3xl">{{ $tugasSekolah->deskripsi }}</p>
            @endif
        </div>
    </div>

    <div class="card-figma anime-stagger p-6 overflow-x-auto">
        <h2 class="font-bold text-gray-800 mb-4">📋 Status Pengerjaan Siswa ({{ $tugasSekolah->tugasSiswa->count() }} Siswa)</h2>

        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-gray-200 text-xs text-gray-500 uppercase">
                    <th class="py-3 px-3">Nama Siswa</th>
                    <th class="py-3 px-3">Status</th>
                    <th class="py-3 px-3">Progres Sub-Tugas</th>
                    <th class="py-3 px-3">Catatan Siswa</th>
                    <th class="py-3 px-3">Waktu Selesai</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($tugasSekolah->tugasSiswa as $item)
                    @php
                        $subTotal = $item->subTugas->count();
                        $subDone = $item->subTugas->where('is_done', true)->count();
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="py-3.5 px-3">
                            <p class="font-bold text-gray-800">{{ $item->user->name }}</p>
                            <p class="text-[11px] text-gray-400">{{ $item->user->email }}</p>
                        </td>
                        <td class="py-3.5 px-3">
                            <span class="text-[11px] font-extrabold px-3 py-1 rounded-full {{ $item->status === 'selesai' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $item->status === 'selesai' ? '✓ SELESAI' : 'BELUM' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-xs text-gray-600">
                            @if($subTotal > 0)
                                {{ $subDone }} / {{ $subTotal }} langkah selesai
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-3.5 px-3 text-xs text-gray-600 max-w-xs">
                            {{ $item->catatan_siswa ?: '-' }}
                        </td>
                        <td class="py-3.5 px-3 text-xs text-gray-500">
                            {{ $item->completed_at ? $item->completed_at->format('d M Y, H:i') : '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
