@extends('layouts.app')
@section('title','Home')

@section('content')
<div class="hero">
    <div class="hero-inner">
        <img src="{{ asset('images/LOGO USMJAYA.png') }}" alt="Logo" class="logo">
        <div class="hero-text">
            <h1>Tabel Mahasiswa</h1>
            <p>Kelola data mahasiswa dengan mudah — tambah, ubah, atau hapus data mahasiswa.</p>
            <a href="{{ route('mahasiswa.index') }}" class="btn primary">Lihat Data Mahasiswa</a>
        </div>
    </div>
</div>
@endsection
