@extends('layouts.app')

@section('content')
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Daftar Pengajuan Magang</h1>
                <p>Kelola status pengajuan magang mahasiswa.</p>
            </div>
            <div>
                <a href="{{ route('applications.print') }}" style="padding:10px 18px;border-radius:10px;background:#6366f1;color:#fff;text-decoration:none;margin-right:8px;">Print</a>
                <a href="{{ route('applications.create') }}" style="padding:10px 18px;border-radius:10px;background:#0f766e;color:#fff;text-decoration:none;">Buat Pengajuan</a>
            </div>
        </div>
        @if($applications->count())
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
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $application)
                        <tr>
                            <td>{{ $loop->iteration + ($applications->currentPage() - 1) * $applications->perPage() }}</td>
                            <td>{{ $application->student->name }}</td>
                            <td>{{ $application->internship->title }}</td>
                            <td>{{ $application->internship->company->name }}</td>
                            <td>{{ $application->supervisor->name ?? '-' }}</td>
                            <td>{{ ucfirst($application->status) }}</td>
                            <td>{{ $application->report_path ?? '-' }}</td>
                            <td>
                                <a href="{{ route('applications.edit', $application) }}">Ubah</a>
                                <form action="{{ route('applications.destroy', $application) }}" method="POST" style="display:inline-block;margin-left:10px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:none;border:none;color:#dc2626;cursor:pointer;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $applications->links() }}
        @else
            <p>Belum ada pengajuan magang.</p>
        @endif
    </div>
@endsection
