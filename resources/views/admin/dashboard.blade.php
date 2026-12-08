@extends('layouts.app')
@section('title', 'Dashboard Admin - Diarify')

@section('content')
    <div class="header-maroon rounded-3xl p-7 text-white shadow-lg mb-8">
        <h1 class="text-2xl font-extrabold">Dashboard Administrator</h1>
        <p class="text-sm text-red-100">Ringkasan data master dan statistik pengguna Diarify</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
        <div class="card-figma p-5">
            <p class="text-xs text-gray-500 font-semibold">Total Pengguna</p>
            <p class="text-3xl font-extrabold text-maroon mt-1">{{ $totalUsers }}</p>
        </div>
        <div class="card-figma p-5">
            <p class="text-xs text-gray-500 font-semibold">Total Catatan Jurnal</p>
            <p class="text-3xl font-extrabold text-maroon mt-1">{{ $totalJurnal }}</p>
        </div>
        <div class="card-figma p-5">
            <p class="text-xs text-gray-500 font-semibold">Total Tugas Tercatat</p>
            <p class="text-3xl font-extrabold text-maroon mt-1">{{ $totalTugas }}</p>
        </div>
    </div>

    <div class="card-figma p-6 max-w-2xl">
        <h2 class="font-bold text-gray-800 mb-4">📊 Distribusi Mood Seluruh Pengguna</h2>
        <canvas id="adminMoodChart" height="140"></canvas>
    </div>

    <script>
        new Chart(document.getElementById('adminMoodChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($moodStats->pluck('nama_mood')) !!},
                datasets: [{
                    label: 'Jumlah Jurnal',
                    data: {!! json_encode($moodStats->pluck('jurnal_count')) !!},
                    backgroundColor: '#7A1C1C',
                    borderRadius: 8,
                }]
            }
        });
    </script>
@endsection
