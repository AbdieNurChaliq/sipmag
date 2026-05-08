@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>{{ $supervisor->exists ? 'Edit Pembimbing' : 'Tambah Pembimbing' }}</h1>
        <form method="POST" action="{{ $supervisor->exists ? route('supervisors.update', $supervisor) : route('supervisors.store') }}">
            @csrf
            @if($supervisor->exists)
                @method('PUT')
            @endif

            <label for="name">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name', $supervisor->name) }}" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $supervisor->email) }}" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />
            <label for="phone">Telepon</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone', $supervisor->phone) }}" style="width:100%;padding:10px;margin:8px 0;border:1px solid #d1d5db;border-radius:10px;" />

            <button type="submit" style="padding:12px 20px;border:none;border-radius:12px;background:#0f766e;color:#fff;font-weight:600;">{{ $supervisor->exists ? 'Perbarui' : 'Simpan' }}</button>
        </form>
    </div>
@endsection
