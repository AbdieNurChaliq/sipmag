@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>{{ $application->exists ? 'Edit Pengajuan Magang' : 'Tambah Pengajuan Magang' }}</h1>
        <form method="POST" action="{{ $application->exists ? route('applications.update', $application) : route('applications.store') }}">
            @csrf
            @if($application->exists)
                @method('PUT')
            @endif

            <label for="student_id">Mahasiswa</label>
            <select id="student_id" name="student_id" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;">
                <option value="">Pilih mahasiswa</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ old('student_id', $application->student_id) == $student->id ? 'selected' : '' }}>{{ $student->name }} ({{ $student->student_number }})</option>
                @endforeach
            </select>

            <label for="internship_id">Lowongan</label>
            <select id="internship_id" name="internship_id" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;">
                <option value="">Pilih lowongan</option>
                @foreach($internships as $internship)
                    <option value="{{ $internship->id }}" {{ old('internship_id', $application->internship_id) == $internship->id ? 'selected' : '' }}>{{ $internship->title }} - {{ $internship->company->name }}</option>
                @endforeach
            </select>

            <label for="supervisor_id">Dosen Pembimbing</label>
            <select id="supervisor_id" name="supervisor_id" style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;">
                <option value="">Pilih pembimbing (opsional)</option>
                @foreach($supervisors as $supervisor)
                    <option value="{{ $supervisor->id }}" {{ old('supervisor_id', $application->supervisor_id) == $supervisor->id ? 'selected' : '' }}>{{ $supervisor->name }}</option>
                @endforeach
            </select>

            <label for="report_path">Link/Path Laporan</label>
            <input id="report_path" type="text" name="report_path" value="{{ old('report_path', $application->report_path) }}" style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />

            @if($application->exists)
                <label for="status">Status</label>
                <select id="status" name="status" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;">
                    <option value="pending" {{ old('status', $application->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ old('status', $application->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ old('status', $application->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            @endif

            <button type="submit" style="padding:12px 20px;border:none;border-radius:12px;background:#0f766e;color:#fff;font-weight:600;">{{ $application->exists ? 'Perbarui' : 'Kirim' }}</button>
        </form>
    </div>
@endsection
