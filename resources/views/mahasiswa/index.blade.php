@extends('layouts.app')
@section('title','Data Mahasiswa')

@section('content')
<h1 class="title">Tabel Mahasiswa</h1>

<div class="table-wrap">
    <table class="m-table">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Fakultas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mahasiswas as $mhs)
            <tr>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->fakultas }}</td>
                <td class="actions">
                    <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-edit">Edit</a>
                    <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" onsubmit="return confirm('Hapus data?')" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-delete" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<hr>

<h2>Tambah Mahasiswa</h2>
<form action="{{ route('mahasiswa.store') }}" method="POST" class="form-grid">
    @csrf
    <div>
        <input type="text" name="nim" placeholder="NIM" value="{{ old('nim') }}">
        @error('nim') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div>
        <input type="text" name="nama" placeholder="Nama" value="{{ old('nama') }}">
        @error('nama') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div>
        <input type="text" name="fakultas" placeholder="Fakultas" value="{{ old('fakultas') }}">
        @error('fakultas') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div>
        <button class="btn btn-add" type="submit">Tambah</button>
    </div>
</form>

@endsection
