@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Struktur Database & Migration</h1>
        <p>Desain minimal 5 tabel untuk mendukung sistem pengelolaan magang.</p>

        <h2>Rancangan Tabel</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Tabel</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>students</td>
                    <td>Data mahasiswa yang mendaftar magang.</td>
                </tr>
                <tr>
                    <td>companies</td>
                    <td>Data perusahaan mitra dan lowongan.</td>
                </tr>
                <tr>
                    <td>internships</td>
                    <td>Detail lowongan magang dan hubungan perusahaan.</td>
                </tr>
                <tr>
                    <td>applications</td>
                    <td>Pendaftaran magang mahasiswa untuk setiap lowongan.</td>
                </tr>
                <tr>
                    <td>supervisors</td>
                    <td>Data dosen pembimbing yang menyetujui pendaftaran.</td>
                </tr>
            </tbody>
        </table>

        <h2>Contoh Migration Laravel</h2>
        <pre style="background:#f8fafc;padding:16px;border-radius:12px;overflow:auto;">Schema::create('internships', function (Blueprint $table) {
    $table->id();
    $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
    $table->string('title');
    $table->text('description');
    $table->string('location');
    $table->enum('status', ['open', 'closed'])->default('open');
    $table->timestamps();
});

Schema::create('applications', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
    $table->foreignId('internship_id')->constrained('internships')->cascadeOnDelete();
    $table->foreignId('supervisor_id')->nullable()->constrained('supervisors')->nullOnDelete();
    $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
    $table->text('report_path')->nullable();
    $table->timestamps();
});</pre>

        <h2>Relasi Antar Tabel</h2>
        <ul>
            <li>Mahasiswa memiliki banyak pendaftaran magang (Student hasMany Applications).</li>
            <li>Perusahaan mitra memiliki banyak lowongan magang (Company hasMany Internships).</li>
            <li>Lowongan magang dimiliki oleh perusahaan (Internship belongsTo Company).</li>
            <li>Pendaftaran magang terhubung ke mahasiswa dan lowongan (Application belongsTo Student, Internship).</li>
        </ul>
    </div>
@endsection
