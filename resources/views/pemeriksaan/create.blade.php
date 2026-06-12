@extends('layouts.app')

@section('title', 'Tambah Pemeriksaan')

@section('content')
    <h2>Tambah Pemeriksaan</h2>

    <form action="{{ route('pemeriksaan.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Pasien</label>
            <select name="pasien_id" class="form-control" required>
                <option value="">-- Pilih Pasien --</option>
                @foreach($pasiens as $pasien)
                    <option value="{{ $pasien->id }}">{{ $pasien->nama_pasien }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Dokter</label>
            <select name="dokter_id" class="form-control" required>
                <option value="">-- Pilih Dokter --</option>
                @foreach($dokters as $dokter)
                    <option value="{{ $dokter->id }}">{{ $dokter->nama_dokter }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Obat</label>
            <select name="obat_id" class="form-control" required>
                <option value="">-- Pilih Obat --</option>
                @foreach($obats as $obat)
                    <option value="{{ $obat->id }}">{{ $obat->nama_obat }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Periksa</label>
            <input type="date" name="tanggal_periksa" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Diagnosa</label>
            <input type="text" name="diagnosa" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Keluhan</label>
            <input type="text" name="keluhan" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('pemeriksaan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
