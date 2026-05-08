@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>{{ $company->exists ? 'Edit Perusahaan' : 'Tambah Perusahaan' }}</h1>
        <form method="POST" action="{{ $company->exists ? route('companies.update', $company) : route('companies.store') }}">
            @csrf
            @if($company->exists)
                @method('PUT')
            @endif

            <label for="name">Nama Perusahaan</label>
            <input id="name" type="text" name="name" value="{{ old('name', $company->name) }}" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />
            <label for="industry">Industri</label>
            <input id="industry" type="text" name="industry" value="{{ old('industry', $company->industry) }}" style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />
            <label for="location">Lokasi</label>
            <input id="location" type="text" name="location" value="{{ old('location', $company->location) }}" style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />
            <label for="contact_person">Kontak Person</label>
            <input id="contact_person" type="text" name="contact_person" value="{{ old('contact_person', $company->contact_person) }}" style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />
            <label for="contact_email">Email Kontak</label>
            <input id="contact_email" type="email" name="contact_email" value="{{ old('contact_email', $company->contact_email) }}" style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />

            <button type="submit" style="padding:12px 20px;border:none;border-radius:12px;background:#0f766e;color:#fff;font-weight:600;">{{ $company->exists ? 'Perbarui' : 'Simpan' }}</button>
        </form>
    </div>
@endsection
