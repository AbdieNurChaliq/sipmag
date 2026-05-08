@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>{{ $internship->exists ? 'Edit Lowongan Magang' : 'Tambah Lowongan Magang' }}</h1>
        <form method="POST" action="{{ $internship->exists ? route('internships.update', $internship) : route('internships.store') }}">
            @csrf
            @if($internship->exists)
                @method('PUT')
            @endif

            <label for="company_id">Perusahaan</label>
            <select id="company_id" name="company_id" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;">
                <option value="">Pilih perusahaan</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}" {{ old('company_id', $internship->company_id) == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                @endforeach
            </select>

            <label for="title">Judul Lowongan</label>
            <input id="title" type="text" name="title" value="{{ old('title', $internship->title) }}" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />

            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;min-height:120px;">{{ old('description', $internship->description) }}</textarea>

            <label for="location">Lokasi</label>
            <input id="location" type="text" name="location" value="{{ old('location', $internship->location) }}" style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />

            <label for="status">Status</label>
            <select id="status" name="status" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;">
                <option value="open" {{ old('status', $internship->status) == 'open' ? 'selected' : '' }}>Open</option>
                <option value="closed" {{ old('status', $internship->status) == 'closed' ? 'selected' : '' }}>Closed</option>
            </select>

            <button type="submit" style="padding:12px 20px;border:none;border-radius:12px;background:#0f766e;color:#fff;font-weight:600;">{{ $internship->exists ? 'Perbarui' : 'Simpan' }}</button>
        </form>
    </div>
@endsection
