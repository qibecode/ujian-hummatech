@extends('layouts.app')

@section('title', 'Data Dokter')

@section('content')
    <h2>Data Dokter</h2>

    <a href="{{ route('dokter.create') }}" class="btn btn-primary mb-3">+ Tambah Dokter</a>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Dokter</th>
                <th>Spesialis</th>
                <th>No Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dokters as $no => $dokter)
                <tr>
                    <td>{{ $no + 1 }}</td>
                    <td>{{ $dokter->nama_dokter }}</td>
                    <td>{{ $dokter->spesialis }}</td>
                    <td>{{ $dokter->no_telepon }}</td>
                    <td>
                        <a href="{{ route('dokter.edit', $dokter->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('dokter.destroy', $dokter->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data dokter</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
