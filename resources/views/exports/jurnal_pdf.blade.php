<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Jurnal - Diarify</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #222; }
        .header { background: #7A1C1C; color: #fff; padding: 15px; border-radius: 6px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #FDF2F2; color: #7A1C1C; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin:0;">Laporan Catatan Jurnal - Diarify</h2>
        <p style="margin:4px 0 0;">Pengguna: {{ $user->name }} ({{ $user->email }})</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Mood</th>
                <th>Judul</th>
                <th>Isi Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jurnals as $i => $j) {{-- untuk perulangan --}}
                <tr>
                    <td>{{ $i + 1 }}</td> {{-- menampilan mulai dari no 1+ --}}
                    <td>{{ $j->tanggal->format('d/m/Y') }}</td> {{-- mengambil kolom tanggal dari jurnal --}}
                    <td>{{ $j->mood->nama_mood }}</td> {{-- Mengambil data nama_mood dari relasi mood milik jurnal $j --}}
                    <td>{{ $j->judul }}</td> {{-- menampilkan judul jurnal --}}
                    <td>{{ $j->isi }}</td> {{-- Menampilkan isi catatan jurnal $j --}}
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
