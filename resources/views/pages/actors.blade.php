@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Identifikasi Aktor SIPMAG</h1>
        <p>Berikut identifikasi aktor dan hak akses utama pada sistem magang.</p>

        <h2>Daftar Aktor</h2>
        <ul>
            <li><strong>Mahasiswa</strong> - mencari lowongan, mendaftar magang, unggah laporan.</li>
            <li><strong>Dosen Pembimbing</strong> - menyetujui pendaftaran, menilai laporan, memantau mahasiswa.</li>
            <li><strong>Admin Program Studi</strong> - mengelola data perusahaan, approve lowongan, memantau pendaftaran.</li>
            <li><strong>Perusahaan Mitra</strong> - memposting lowongan, menerima/menolak pendaftaran mahasiswa.</li>
        </ul>

        <h2>Matriks Hak Akses</h2>
        <table>
            <thead>
                <tr>
                    <th>Aktor</th>
                    <th>Akses Utama</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Mahasiswa</td>
                    <td>Lowongan, Pendaftaran, Laporan</td>
                    <td>Cari lowongan, daftar, unggah laporan</td>
                </tr>
                <tr>
                    <td>Dosen Pembimbing</td>
                    <td>Persetujuan Pendaftaran, Penilaian</td>
                    <td>Approve pendaftaran, nilai laporan</td>
                </tr>
                <tr>
                    <td>Admin Program Studi</td>
                    <td>Manajemen Mitra, Lowongan, Data Magang</td>
                    <td>Kelola perusahaan, setujui lowongan, pantau status</td>
                </tr>
                <tr>
                    <td>Perusahaan Mitra</td>
                    <td>Posting Lowongan, Seleksi Mahasiswa</td>
                    <td>Upload lowongan, terima/tolak pendaftaran</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
