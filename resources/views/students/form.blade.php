@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>{{ $student->exists ? 'Edit Mahasiswa' : 'Tambah Mahasiswa' }}</h1>
        <form method="POST" action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}">
            @csrf
            @if($student->exists)
                @method('PUT')
            @endif

            <label for="student_number">NIM</label>
            <input id="student_number" type="text" name="student_number" value="{{ old('student_number', $student->student_number) }}" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />
            <label for="name">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name', $student->name) }}" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $student->email) }}" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />
            <label for="major">Jurusan</label>
            <input id="major" type="text" name="major" value="{{ old('major', $student->major) }}" style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />
            <label for="phone">Telepon</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone', $student->phone) }}" style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />

            <button type="submit" style="padding:12px 20px;border:none;border-radius:12px;background:#0f766e;color:#fff;font-weight:600;">{{ $student->exists ? 'Perbarui' : 'Simpan' }}</button>
        </form>
    </div>
@endsection
