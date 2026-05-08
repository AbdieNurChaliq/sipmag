@extends('layouts.app')

@section('content')
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Daftar Lowongan Magang</h1>
                <p>Lowongan magang yang tersedia dan dapat diajukan oleh mahasiswa.</p>
            </div>
            <div>
                <a href="{{ route('internships.print') }}" style="padding:10px 18px;border-radius:10px;background:#6366f1;color:#fff;text-decoration:none;margin-right:8px;">Print</a>
                <a href="{{ route('internships.create') }}" style="padding:10px 18px;border-radius:10px;background:#0f766e;color:#fff;text-decoration:none;">Tambah Lowongan</a>
            </div>
        </div>
        @if($internships->count())
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Posisi</th>
                        <th>Perusahaan</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($internships as $internship)
                        <tr>
                            <td>{{ $loop->iteration + ($internships->currentPage() - 1) * $internships->perPage() }}</td>
                            <td>{{ $internship->title }}</td>
                            <td>{{ $internship->company->name }}</td>
                            <td>{{ $internship->location ?? '-' }}</td>
                            <td>{{ ucfirst($internship->status) }}</td>
                            <td>
                                <a href="{{ route('internships.edit', $internship) }}">Edit</a>
                                <form action="{{ route('internships.destroy', $internship) }}" method="POST" style="display:inline-block;margin-left:10px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:none;border:none;color:#dc2626;cursor:pointer;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $internships->links() }}
        @else
            <p>Belum ada lowongan magang.</p>
        @endif
    </div>
@endsection
