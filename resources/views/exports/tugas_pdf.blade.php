<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Tugas - Diarify</title>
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
        <h2 style="margin:0;">Laporan Daftar Tugas - Diarify</h2>
        <p style="margin:4px 0 0;">Siswa: {{ $user->name }} ({{ $user->email }})</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Sumber</th>
                <th>Judul Tugas</th>
                <th>Mapel / Kategori</th>
                <th>Deadline</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tugasList as $i => $t)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $t->sumber_tugas === 'guru' ? 'Tugas Guru' : 'Tugas Tambahan' }}</td>
                    <td>{{ $t->judul_tugas }}</td>
                    <td>{{ $t->mata_pelajaran ?: $t->kategori->nama_kategori }}</td>
                    <td>{{ $t->deadline->format('d/m/Y H:i') }}</td>
                    <td>{{ strtoupper($t->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
