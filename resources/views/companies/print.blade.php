<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Print - Daftar Perusahaan</title>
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
        <h1>Daftar Perusahaan Mitra</h1>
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
                <th>Industri</th>
                <th>Lokasi</th>
                <th>Kontak Person</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @forelse($companies as $company)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $company->name }}</td>
                    <td>{{ $company->industry ?? '-' }}</td>
                    <td>{{ $company->location ?? '-' }}</td>
                    <td>{{ $company->contact_person ?? '-' }}</td>
                    <td>{{ $company->contact_email ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">Tidak ada data perusahaan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <script>
        window.print();
    </script>
</body>
</html>
