@extends('layouts.app')

@section('title', 'Edit Pemeriksaan')

@section('content')
    <h2>Edit Pemeriksaan</h2>

    <form action="{{ route('pemeriksaan.update', $pemeriksaan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Pasien</label>
            <select name="pasien_id" class="form-control" required>
                @foreach($pasiens as $pasien)
                    <option value="{{ $pasien->id }}" {{ $pemeriksaan->pasien_id == $pasien->id ? 'selected' : '' }}>
                        {{ $pasien->nama_pasien }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Dokter</label>
            <select name="dokter_id" class="form-control" required>
                @foreach($dokters as $dokter)
                    <option value="{{ $dokter->id }}" {{ $pemeriksaan->dokter_id == $dokter->id ? 'selected' : '' }}>
                        {{ $dokter->nama_dokter }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Obat</label>
            <select name="obat_id" class="form-control" required>
                @foreach($obats as $obat)
                    <option value="{{ $obat->id }}" {{ $pemeriksaan->obat_id == $obat->id ? 'selected' : '' }}>
                        {{ $obat->nama_obat }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Periksa</label>
            <input type="date" name="tanggal_periksa" class="form-control" value="{{ $pemeriksaan->tanggal_periksa }}" required>
        </div>

        <div class="mb-3">
            <label>Diagnosa</label>
            <input type="text" name="diagnosa" class="form-control" value="{{ $pemeriksaan->diagnosa }}" required>
        </div>

        <div class="mb-3">
            <label>Keluhan</label>
            <input type="text" name="keluhan" class="form-control" value="{{ $pemeriksaan->keluhan }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('pemeriksaan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
