<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\LogAktifitas;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alats = Alat::all();
        return view('alats.index', compact('alats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori::all();
        return view('alats.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Alat::create([
            'nama_alat' => $request->nama_alat,
            'kategori_id' => $request->kategori_id,
            'deskripsi' => $request->deskripsi,
            'kondisi' => $request->kondisi,
            'status' => $request->status,
        ]);

        LogAktifitas::create([
            'aksi' => 'create',
            'deskripsi' => 'data alat berhasil di tambahkan'.$request->nama_alat.'berhasil ditambahkan'
        ]);

        return redirect()->route('alat.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $alat = Alat::findOrFail($id);
        $kategori = Kategori::all();

        return view('alats.show', compact('alat', 'kategori'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $alat = Alat::findOrFail($id);
        $kategori = Kategori::all();
        return view('alats.edit', compact('alat', 'kategori')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);
        $alat->update([
            'nama_alat' => $request->nama_alat,
            'kategori_id' => $request -> kategori_id,
            'deskripsi' => $request -> deskripsi,
            'kondisi' => $request -> kondisi,
            'status' => $request -> status,
        ]);

        return redirect()->route('alat.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $alat = Alat::findOrFail($id);
        $alat->delete();

        return redirect()->route('alat.index');
    }
}
