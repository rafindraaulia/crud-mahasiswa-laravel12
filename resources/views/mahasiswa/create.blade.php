@extends('layouts.app')
@section('title','Tambah Mahasiswa')

@section('content')
<h1>Tambah Mahasiswa</h1>
<form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf
    <label>NIM</label>
    <input name="nim" value="{{ old('nim') }}">
    @error('nim') <div class="error">{{ $message }}</div> @enderror

    <label>Nama</label>
    <input name="nama" value="{{ old('nama') }}">
    @error('nama') <div class="error">{{ $message }}</div> @enderror

    <label>Fakultas</label>
    <input name="fakultas" value="{{ old('fakultas') }}">
    @error('fakultas') <div class="error">{{ $message }}</div> @enderror

    <button class="btn">Simpan</button>
</form>
@endsection
