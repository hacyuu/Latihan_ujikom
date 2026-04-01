<?php

namespace App\Http\Controllers;

use App\Models\pelanggan;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pelanggan = pelanggan::all();
        return view('pelanggan.index', compact('pelanggan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'umur' => $request->umur
        ]);

        LogAktivitas::create([
            'aksi' => 'create',
            'deskripsi' => 'menambahkan data pelanggan'.$data->nama_pelanggan
        ]);

        return redirect()->route('pelanggan.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(pelanggan $pelanggan)
    {
        $pelanggan = pelanggan::all();
        return view('pelanggan.show', compact('pelanggan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $pelanggan = pelanggan::findOrFail($id);
        return view('pelanggan.edit',compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = pelanggan::findOrFail($id);
        $data->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'umur'=> $request->umur
        ]);

        Logaktivitas::create([
            'aksi' => 'update',
            'deskripsi' => 'melakukan update data pada'.$data->nama_pelanggan
        ]);

        return redirect()->route('pelanggan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $data = pelanggan::findOrFail($id);
        $data-> delete();

        LogAktivitas::create([
            'aksi' => 'delete',
            'deskripsi' => 'telah menghapus'.$data->nama_pelanggan
        ]);
        
        return Redirect()->route('pelanggan.index');


    }
}
