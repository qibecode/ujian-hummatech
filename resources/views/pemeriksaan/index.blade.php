@extends('layouts.app')

@section('title', 'Data Pemeriksaan')

@section('content')

<h2>Data Pemeriksaan</h2>

<a href="{{ route('pemeriksaan.create') }}" class="btn btn-primary mb-3">+ Tambah Pemeriksaan</a>

<table class="table table-bordered">
    <thead class="table-light">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Pasien</th>
            <th>Dokter</th>
            <th>Diagnosa</th>
            <th>Keluhan</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($pemeriksaans as $no => $pemeriksaan)
        <tr>
            <td>{{ $no + 1 }}</td>
            <td>{{ $pemeriksaan->tanggal_periksa }}</td>
            <td>{{ $pemeriksaan->pasien->nama_pasien }}</td>
            <td>{{ $pemeriksaan->dokter->nama_dokter }}</td>
            <td>{{ $pemeriksaan->diagnosa }}</td>
            <td>{{ $pemeriksaan->keluhan }}</td>
            <td>
                <a href="{{ route('pemeriksaan.edit', $pemeriksaan->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('pemeriksaan.destroy', $pemeriksaan->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        
        @empty

        <tr>
            <td colspan="5" class="text-center">Belum ada data pemeriksaan</td>
        </tr>

        @endforelse

    </tbody>

</table>

@endsection