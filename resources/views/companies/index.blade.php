@extends('layouts.app')

@section('content')
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Daftar Perusahaan Mitra</h1>
                <p>Kelola perusahaan mitra yang menyediakan lowongan magang.</p>
            </div>
            <div>
                <a href="{{ route('companies.print') }}" style="padding:10px 18px;border-radius:10px;background:#6366f1;color:#fff;text-decoration:none;margin-right:8px;">Print</a>
                <a href="{{ route('companies.create') }}" style="padding:10px 18px;border-radius:10px;background:#0f766e;color:#fff;text-decoration:none;">Tambah Perusahaan</a>
            </div>
        </div>
        @if($companies->count())
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Industri</th>
                        <th>Lokasi</th>
                        <th>Kontak</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($companies as $company)
                        <tr>
                            <td>{{ $loop->iteration + ($companies->currentPage() - 1) * $companies->perPage() }}</td>
                            <td>{{ $company->name }}</td>
                            <td>{{ $company->industry ?? '-' }}</td>
                            <td>{{ $company->location ?? '-' }}</td>
                            <td>{{ $company->contact_person ?? '-' }}<br>{{ $company->contact_email ?? '-' }}</td>
                            <td>
                                <a href="{{ route('companies.edit', $company) }}">Edit</a>
                                <form action="{{ route('companies.destroy', $company) }}" method="POST" style="display:inline-block;margin-left:10px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:none;border:none;color:#dc2626;cursor:pointer;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $companies->links() }}
        @else
            <p>Belum ada perusahaan mitra.</p>
        @endif
    </div>
@endsection
