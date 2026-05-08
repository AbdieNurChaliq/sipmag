@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Routes, Controller dan Model Design</h1>
        <p>Halaman ini menunjukkan struktur route dan cara controller menangani proses pengajuan magang.</p>

        <h2>Route yang Dibutuhkan</h2>
        <table>
            <thead>
                <tr>
                    <th>Route</th>
                    <th>Method</th>
                    <th>Tujuan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>/</td>
                    <td>GET</td>
                    <td>Beranda SIPMAG</td>
                </tr>
                <tr>
                    <td>/actors</td>
                    <td>GET</td>
                    <td>Informasi aktor dan hak akses</td>
                </tr>
                <tr>
                    <td>/database</td>
                    <td>GET</td>
                    <td>Struktur tabel dan migration</td>
                </tr>
                <tr>
                    <td>/design</td>
                    <td>GET</td>
                    <td>Desain routes, controller, model</td>
                </tr>
            </tbody>
        </table>

        <h2>Struktur Controller</h2>
        <p>Controller utama untuk website sederhana ini menggunakan satu controller:</p>
        <pre style="background:#f8fafc;padding:16px;border-radius:12px;overflow:auto;">class PageController extends Controller
{
    public function home() { return view('pages.home'); }
    public function actors() { return view('pages.actors'); }
    public function database() { return view('pages.database'); }
    public function design() { return view('pages.design'); }
}</pre>

        <h2>Desain Model</h2>
        <ul>
            <li><strong>Student</strong> - menyimpan data mahasiswa.</li>
            <li><strong>Company</strong> - menyimpan data perusahaan mitra.</li>
            <li><strong>Supervisor</strong> - menyimpan data dosen pembimbing.</li>
            <li><strong>Internship</strong> - menyimpan lowongan magang.</li>
            <li><strong>Application</strong> - menyimpan pendaftaran mahasiswa.</li>
        </ul>

        <h2>Proses Pengajuan</h2>
        <ul>
            <li>Mahasiswa melihat lowongan dan mengisi data pendaftaran.</li>
            <li>Aplikasi disimpan di tabel <code>applications</code> dengan status <code>pending</code>.</li>
            <li>Dosen pembimbing atau admin dapat mengubah status menjadi <code>approved</code> atau <code>rejected</code>.</li>
            <li>Mahasiswa bisa unggah laporan setelah pendaftaran disetujui.</li>
        </ul>
    </div>
@endsection
