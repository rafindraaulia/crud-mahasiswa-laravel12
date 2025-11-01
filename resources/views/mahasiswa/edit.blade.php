@extends('layouts.app')
@section('title','Edit Mahasiswa')

@section('content')
<h1>Edit Mahasiswa</h1>
<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>NIM</label>
    <input name="nim" value="{{ old('nim', $mahasiswa->nim) }}">
    @error('nim') <div class="error">{{ $message }}</div> @enderror

    <label>Nama</label>
    <input name="nama" value="{{ old('nama', $mahasiswa->nama) }}">
    @error('nama') <div class="error">{{ $message }}</div> @enderror

    <label>Fakultas</label>
    <input name="fakultas" value="{{ old('fakultas', $mahasiswa->fakultas) }}">
    @error('fakultas') <div class="error">{{ $message }}</div> @enderror

    <button class="btn primary">Update</button>
    <a href="{{ route('mahasiswa.index') }}" class="btn">Batal</a>
</form>
@endsection
