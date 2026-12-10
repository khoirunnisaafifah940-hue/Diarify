@extends('layouts.app')
@section('title', 'Kelola Tugas Sekolah - Diarify')

@section('content')
    <div class="header-maroon rounded-3xl p-7 text-white shadow-xl mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 anime-stagger">
        <div class="relative z-10">
            <h1 class="text-2xl font-extrabold tracking-tight">Tugas Sekolah (Dari Guru)</h1>
            <p class="text-sm text-red-100 mt-0.5">Buat dan bagikan tugas resmi sekolah ke seluruh siswa atau siswa pilihan</p>
        </div>

        <button onclick="openElasticModal('modalTambahTugasSekolah')" class="btn-shimmer spring-press relative z-10 px-5 py-2.5 rounded-xl bg-white text-maroon font-extrabold text-xs shadow-md hover:bg-red-50 transition">
            + Beri Tugas Sekolah
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($tugasSekolahList as $ts)
            @php
                $persen = $ts->total_ditugaskan > 0 ? round(($ts->total_selesai / $ts->total_ditugaskan) * 100) : 0;
            @endphp
            <div class="card-figma motion-card anime-stagger p-6 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                <span class="text-[11px] font-bold px-3 py-0.5 rounded-full bg-maroon text-white">
                                    {{ $ts->mata_pelajaran }}
                                </span>
                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Target: {{ $ts->target_siswa === 'semua' ? 'Semua Siswa' : 'Siswa Tertentu' }}
                                </span>
                            </div>
                            <h3 class="font-bold text-lg text-gray-800">{{ $ts->judul_tugas }}</h3>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Deadline: {{ $ts->deadline->format('l, d F Y • H:i') }} • Oleh {{ $ts->guru->name }}
                            </p>
                        </div>

                        <form action="{{ route('admin.tugas.destroy', $ts->id) }}" method="POST" onsubmit="return confirm('Hapus tugas sekolah ini? Tugas siswa yang terhubung juga akan dihapus.')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-red-500 font-semibold hover:underline">Hapus</button>
                        </form>
                    </div>

                    @if($ts->deskripsi)
                        <p class="text-xs text-gray-600 mt-3 bg-gray-50 p-3 rounded-xl border border-gray-100">{{ $ts->deskripsi }}</p>
                    @endif

                    @if(!empty($ts->rincian_sub_tugas))
                        <div class="mt-3 pt-3 border-t border-gray-100">
                            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Rincian Langkah Tugas:</p>
                            <ul class="list-disc pl-4 space-y-1 text-xs text-gray-700">
                                @foreach($ts->rincian_sub_tugas as $sub)
                                    <li>{{ $sub }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <div class="mt-5 pt-3 border-t border-gray-100">
                    <div class="flex justify-between items-center text-xs mb-1.5">
                        <span class="font-semibold text-gray-600">Progres Siswa: {{ $ts->total_selesai }} / {{ $ts->total_ditugaskan }} selesai</span>
                        <span class="font-extrabold text-maroon">{{ $persen }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden mb-3">
                        <div class="bg-maroon h-2 rounded-full" style="width: {{ $persen }}%"></div>
                    </div>
                    <a href="{{ route('admin.tugas.show', $ts->id) }}" class="inline-flex items-center gap-1 text-xs font-bold text-maroon hover:underline">
                        Lihat Detail Pengerjaan Per Siswa →
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-2 card-figma anime-stagger p-12 text-center text-gray-400">
                Belum ada tugas sekolah yang diberikan. Klik <strong>+ Beri Tugas Sekolah</strong> untuk mulai membagikan tugas ke siswa.
            </div>
        @endforelse
    </div>

    <!-- Modal Beri Tugas Sekolah -->
    <div id="modalTambahTugasSekolah" class="hidden fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 z-50">
        <div class="modal-box bg-white rounded-3xl max-w-xl w-full p-7 shadow-2xl border border-maroon-border max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-extrabold text-maroon">Buat Tugas Sekolah untuk Siswa</h2>
                <button onclick="closeElasticModal('modalTambahTugasSekolah')" class="text-gray-400 hover:text-maroon text-2xl font-bold leading-none">&times;</button>
            </div>

            <form action="{{ route('admin.tugas.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Judul Tugas</label>
                        <input type="text" name="judul_tugas" placeholder="Contoh: Laporan Praktikum CRUD" required class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Mata Pelajaran</label>
                        <input type="text" name="mata_pelajaran" placeholder="Contoh: Pemrograman Web / MTK" required class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Deadline Pengumpulan</label>
                        <input type="datetime-local" name="deadline" required class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Target Penerima</label>
                        <select name="target_siswa" id="targetSiswaSelect" onchange="toggleSiswaPicker()" class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon">
                            <option value="semua">Semua Siswa ({{ $siswaList->count() }} siswa)</option>
                            <option value="tertentu">Pilih Siswa Tertentu</option>
                        </select>
                    </div>
                </div>

                <div id="siswaPickerBox" class="hidden p-3.5 rounded-2xl bg-maroon-soft/60 border border-maroon-border">
                    <p class="text-xs font-bold text-maroon mb-2">Pilih Siswa Penerima Tugas:</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-36 overflow-y-auto">
                        @foreach($siswaList as $siswa)
                            <label class="flex items-center gap-2 text-xs bg-white px-3 py-2 rounded-xl border cursor-pointer">
                                <input type="checkbox" name="siswa_ids[]" value="{{ $siswa->id }}" class="accent-[#7A1C1C]">
                                <span class="truncate font-medium">{{ $siswa->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold mb-1">Instruksi / Deskripsi Tugas</label>
                    <textarea name="deskripsi" rows="3" placeholder="Tuliskan instruksi lengkap tugas untuk siswa..." class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:border-maroon"></textarea>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="block text-xs font-bold">Checklist Langkah Pengerjaan (Sub-Tugas)</label>
                        <button type="button" onclick="tambahLangkahGuru()" class="text-[11px] font-bold text-maroon hover:underline">+ Tambah Langkah</button>
                    </div>
                    <div id="guruSubTugasContainer" class="space-y-2 max-h-36 overflow-y-auto pr-1">
                        <input type="text" name="sub_tugas[]" placeholder="Langkah 1 (opsional)" class="w-full px-3.5 py-2 rounded-xl border text-xs">
                        <input type="text" name="sub_tugas[]" placeholder="Langkah 2 (opsional)" class="w-full px-3.5 py-2 rounded-xl border text-xs">
                    </div>
                </div>

                <button type="submit" class="btn-shimmer spring-press w-full py-3 rounded-xl bg-maroon text-white font-bold text-sm hover:bg-maroon-dark transition shadow-md">
                    Bagikan Tugas ke Siswa
                </button>
            </form>
        </div>
    </div>

    <script>
        function toggleSiswaPicker() {
            const val = document.getElementById('targetSiswaSelect').value;
            const box = document.getElementById('siswaPickerBox');
            box.classList.toggle('hidden', val !== 'tertentu');
        }

        function tambahLangkahGuru() {
            const container = document.getElementById('guruSubTugasContainer');
            const idx = container.children.length + 1;
            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'sub_tugas[]';
            input.placeholder = `Langkah ${idx} (opsional)`;
            input.className = 'w-full px-3.5 py-2 rounded-xl border text-xs';
            container.appendChild(input);
        }
    </script>
@endsection
