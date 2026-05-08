@extends('layouts.app')

@section('content')
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Daftar Mahasiswa</h1>
                <p>Pengguna dapat menambah, mengubah, dan menghapus data mahasiswa.</p>
            </div>
            <div>
                <a href="{{ route('students.print') }}" style="padding:10px 18px;border-radius:10px;background:#6366f1;color:#fff;text-decoration:none;margin-right:8px;">Print</a>
                <a href="{{ route('students.create') }}" style="padding:10px 18px;border-radius:10px;background:#0f766e;color:#fff;text-decoration:none;">Tambah Mahasiswa</a>
            </div>
        </div>
        @if($students->count())
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Jurusan</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        <tr>
                            <td>{{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}</td>
                            <td>{{ $student->student_number }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->major ?? '-' }}</td>
                            <td>{{ $student->phone ?? '-' }}</td>
                            <td>
                                <a href="{{ route('students.edit', $student) }}">Edit</a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline-block;margin-left:10px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:none;border:none;color:#dc2626;cursor:pointer;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $students->links() }}
        @else
            <p>Belum ada mahasiswa terdaftar.</p>
        @endif
    </div>
@endsection
