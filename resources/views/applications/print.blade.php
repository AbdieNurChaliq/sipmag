<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Print - Daftar Pengajuan Magang</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { text-align: center; margin-bottom: 10px; }
        .header { text-align: center; margin-bottom: 20px; }
        .date { text-align: right; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; font-size: 12px; }
        th { background: #f0f0f0; font-weight: bold; }
        @media print {
            body { margin: 10px; }
            a { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Daftar Pengajuan Magang</h1>
        <p>Sistem Informasi Pengelolaan Magang (SIPMAG)</p>
    </div>
    <div class="date">
        <p>Dicetak pada: {{ date('d-m-Y H:i:s') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Mahasiswa</th>
                <th>Lowongan</th>
                <th>Perusahaan</th>
                <th>Pembimbing</th>
                <th>Status</th>
                <th>Laporan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($applications as $application)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $application->student->name }}</td>
                    <td>{{ $application->internship->title }}</td>
                    <td>{{ $application->internship->company->name }}</td>
                    <td>{{ $application->supervisor->name ?? '-' }}</td>
                    <td>{{ ucfirst($application->status) }}</td>
                    <td>{{ $application->report_path ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Tidak ada data pengajuan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <script>
        window.print();
    </script>
</body>
</html>
