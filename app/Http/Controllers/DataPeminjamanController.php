<?php

namespace App\Http\Controllers;

use App\Models\DataPeminjaman;
use App\Models\Alat;
use App\Models\LogAktifitas;
use Illuminate\Http\Request;

class DataPeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataPeminjaman = DataPeminjaman::all();
        return view('dataPinjaman.index', compact('dataPeminjaman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $alat = Alat::all();
        return view('dataPinjaman.create', compact('alat'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data=DataPeminjaman::create([
            'id_alat' => $request -> id_alat,
            'nama_peminjam' => $request -> nama_peminjam,
            'tgl_pinjam' => $request -> tgl_pinjam,
            'tgl_kembali' => $request -> tgl_kembali,
            'kondisi' => $request -> kondisi,
            'status' => $request -> status,
        ]);

        LogAktifitas::create([
            'aksi' => 'create',
            'deskripsi' => 'Data peminjaman berhasil dibuat'.$data->nama_peminjam.'berhasil dibuat'
        ]);

        return redirect()->route('p.index');
        }


    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
        $dp = DataPeminjaman::findOrFail($id);
        $alat = Alat::all();

        return view('dataPinjaman.show', compact('dp','alat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
        $dp = DataPeminjaman::findOrFail($id);
        $alat = Alat::all();

           

        return view('dataPinjaman.edit', compact('dp','alat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $dp = DataPeminjaman::findOrFail($id);
        $dp->update([
            'id_alat' => $request -> id_alat,
            'nama_peminjam' => $request -> nama_peminjam,
            'tgl_pinjam' => $request -> tgl_pinjam,
             'tgl_kembali' => $request -> tgl_kembali,
            'kondisi' => $request -> kondisi,
            'status' => $request -> status,
        ]);

           LogAktifitas::create([
            'aksi' => 'update',
            'deskripsi' => 'Data peminjaman berhasil diubah.'.$dp->nama_peminjam.'berhasil diubah'
        ]);
        
        return redirect()->route('p.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $dp = DataPeminjaman::findOrfail($id);
        $dp -> delete();

        LogAktifitas::create([
            'aksi' => 'delete',
            'deskripsi' => 'data yang di pinjam telah di hapus'.$dp->namapeminjam.'berhasil dihapus'
        ]);

        return redirect()->route('p.index');
    }
}
