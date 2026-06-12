@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
    <h2>Data Pasien</h2>

    <a href="{{ route('pasien.create') }}" class="btn btn-primary mb-3">+ Tambah Pasien</a>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Pasien</th>
                <th>Alamat</th>
                <th>No Telepon</th>
                <th>Tanggal Lahir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pasiens as $no => $pasien)
                <tr>
                    <td>{{ $no + 1 }}</td>
                    <td>{{ $pasien->nama_pasien }}</td>
                    <td>{{ $pasien->alamat }}</td>
                    <td>{{ $pasien->no_telepon }}</td>
                    <td>{{ $pasien->tanggal_lahir }}</td>
                    <td>
                        <a href="{{ route('pasien.edit', $pasien->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('pasien.destroy', $pasien->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data pasien</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
