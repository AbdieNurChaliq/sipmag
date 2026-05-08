@extends('layouts.app')

@section('content')
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Daftar Dosen Pembimbing</h1>
                <p>Kelola data dosen pembimbing yang akan menilai laporan magang.</p>
            </div>
            <div>
                <a href="{{ route('supervisors.print') }}" style="padding:10px 18px;border-radius:10px;background:#6366f1;color:#fff;text-decoration:none;margin-right:8px;">Print</a>
                <a href="{{ route('supervisors.create') }}" style="padding:10px 18px;border-radius:10px;background:#0f766e;color:#fff;text-decoration:none;">Tambah Pembimbing</a>
            </div>
        </div>
        @if($supervisors->count())
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($supervisors as $supervisor)
                        <tr>
                            <td>{{ $loop->iteration + ($supervisors->currentPage() - 1) * $supervisors->perPage() }}</td>
                            <td>{{ $supervisor->name }}</td>
                            <td>{{ $supervisor->email }}</td>
                            <td>{{ $supervisor->phone ?? '-' }}</td>
                            <td>
                                <a href="{{ route('supervisors.edit', $supervisor) }}">Edit</a>
                                <form action="{{ route('supervisors.destroy', $supervisor) }}" method="POST" style="display:inline-block;margin-left:10px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:none;border:none;color:#dc2626;cursor:pointer;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $supervisors->links() }}
        @else
            <p>Belum ada data dosen pembimbing.</p>
        @endif
    </div>
@endsection
