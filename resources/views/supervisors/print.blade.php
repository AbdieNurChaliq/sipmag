<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Print - Daftar Pembimbing</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { text-align: center; margin-bottom: 10px; }
        .header { text-align: center; margin-bottom: 20px; }
        .date { text-align: right; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        th { background: #f0f0f0; font-weight: bold; }
        @media print {
            body { margin: 10px; }
            a { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Daftar Dosen Pembimbing</h1>
        <p>Sistem Informasi Pengelolaan Magang (SIPMAG)</p>
    </div>
    <div class="date">
        <p>Dicetak pada: {{ date('d-m-Y H:i:s') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
            </tr>
        </thead>
        <tbody>
            @forelse($supervisors as $supervisor)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $supervisor->name }}</td>
                    <td>{{ $supervisor->email }}</td>
                    <td>{{ $supervisor->phone ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">Tidak ada data pembimbing.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <script>
        window.print();
    </script>
</body>
</html>
