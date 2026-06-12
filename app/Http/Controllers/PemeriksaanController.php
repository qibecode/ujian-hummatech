<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use Illuminate\Http\Request;

class PemeriksaanController extends Controller
{
    public function index()
    {
        // Ambil data pemeriksaan beserta relasinya
        $pemeriksaans = Pemeriksaan::with(['pasien', 'dokter', 'obat'])->get();

        return view('pemeriksaan.index', compact('pemeriksaans'));
    }

    public function create()
    {
        $pasiens = Pasien::all();
        $dokters = Dokter::all();
        $obats = Obat::all();

        return view('pemeriksaan.create', compact('pasiens', 'dokters', 'obats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pasien_id' => 'required',
            'dokter_id' => 'required',
            'obat_id' => 'required',
            'tanggal_periksa' => 'required|date',
            'diagnosa' => 'required',
            'keluhan' => 'required',
        ]);

        Pemeriksaan::create($request->all());

        return redirect()->route('pemeriksaan.index')->with('success', 'Pemeriksaan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pemeriksaan = Pemeriksaan::findOrFail($id);
        $pasiens = Pasien::all();
        $dokters = Dokter::all();
        $obats = Obat::all();

        return view('pemeriksaan.edit', compact('pemeriksaan', 'pasiens', 'dokters', 'obats'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pasien_id' => 'required',
            'dokter_id' => 'required',
            'obat_id' => 'required',
            'tanggal_periksa' => 'required|date',
            'diagnosa' => 'required',
            'keluhan' => 'required',
        ]);

        $pemeriksaan = Pemeriksaan::findOrFail($id);
        $pemeriksaan->update($request->all());

        return redirect()->route('pemeriksaan.index')->with('success', 'Pemeriksaan berhasil diupdate!');
    }

    public function destroy($id)
    {
        $pemeriksaan = Pemeriksaan::findOrFail($id);
        $pemeriksaan->delete();

        return redirect()->route('pemeriksaan.index')->with('success', 'Pemeriksaan berhasil dihapus!');
    }
}
