@extends('layouts.app')

@section('title', 'Tambah Dokter')

@section('content')
    <h2>Tambah Dokter</h2>

    <form action="{{ route('dokter.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Dokter</label>
            <input type="text" name="nama_dokter" class="form-control" value="{{ old('nama_dokter') }}" required>
        </div>

        <div class="mb-3">
            <label>Spesialis</label>
            <input type="text" name="spesialis" class="form-control" value="{{ old('spesialis') }}" required>
        </div>

        <div class="mb-3">
            <label>No Telepon</label>
            <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('dokter.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
