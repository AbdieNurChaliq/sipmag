<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIPMAG - Sistem Informasi Pengelolaan Magang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            font-family: 'Inter', sans-serif;
            background: #f5f7fb;
            color: #1f2937;
        }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 0; line-height: 1.6; }
        .page { max-width: 1100px; margin: 0 auto; padding: 28px 20px 48px; }
        header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 32px; }
        .brand { font-size: 1.4rem; font-weight: 700; letter-spacing: -.02em; }
        nav a { margin-right: 18px; color: #374151; text-decoration: none; font-weight: 500; }
        nav a:hover { color: #111827; }
        .active-link { color: #0f766e; }
        .card { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 18px; box-shadow: 0 16px 40px rgba(15, 23, 42, .06); padding: 28px; margin-bottom: 24px; }
        h1, h2, h3 { margin-top: 0; }
        h1 { font-size: 2.4rem; margin-bottom: 12px; }
        h2 { margin-top: 32px; font-size: 1.6rem; }
        p { margin: 0 0 18px; }
        ul { padding-left: 20px; margin: 0 0 18px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        th, td { padding: 12px 14px; border: 1px solid #e5e7eb; text-align: left; }
        th { background: #f8fafc; font-weight: 600; }
        footer { margin-top: 40px; text-align: center; color: #6b7280; }
        .hero { display: grid; gap: 16px; }
        .badge { display: inline-flex; padding: 6px 12px; border-radius: 9999px; background: #d1fae5; color: #065f46; font-size: .88rem; font-weight: 600; }
        @media (max-width: 720px) {
            header { flex-direction: column; align-items: flex-start; }
            nav a { margin: 0 10px 8px 0; }
        }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <div>
                <div class="badge">SIPMAG</div>
                <div class="brand">Sistem Informasi Pengelolaan Magang</div>
            </div>
            <nav>
                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active-link' : '' }}">Beranda</a>
                <a href="{{ route('students.index') }}" class="{{ request()->is('students*') ? 'active-link' : '' }}">Mahasiswa</a>
                <a href="{{ route('companies.index') }}" class="{{ request()->is('companies*') ? 'active-link' : '' }}">Perusahaan</a>
                <a href="{{ route('internships.index') }}" class="{{ request()->is('internships*') ? 'active-link' : '' }}">Lowongan</a>
                <a href="{{ route('applications.index') }}" class="{{ request()->is('applications*') ? 'active-link' : '' }}">Pengajuan</a>
                <a href="{{ route('supervisors.index') }}" class="{{ request()->is('supervisors*') ? 'active-link' : '' }}">Pembimbing</a>
            </nav>
        </header>

        <main>
            @if(session('success'))
                <div class="card" style="border-color:#10b981;background:#ecfdf5;color:#065f46;">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="card" style="border-color:#f87171;background:#fef2f2;color:#991b1b;">
                    <strong>Terjadi kesalahan:</strong>
                    <ul style="margin:8px 0 0;padding-left:18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>

        <footer>
            &copy; {{ date('Y') }} Universitas Muhammadiyah Kalimantan Timur — Web sederhana SIPMAG.
        </footer>
    </div>
</body>
</html>
