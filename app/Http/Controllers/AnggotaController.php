<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = Anggota::orderBy('id', 'desc')->get();
        return view('v_anggota.index', [
            'judul' => 'Data Anggota',
            'index' => $anggota
        ]);
    }
    public function create()
    {
        // Ganti titik (.) jadi koma (,) sebelum kurung kotak
        return view('v_anggota.create', [
            'judul' => 'Tambah Data Anggota'
        ]);
    }
    public function store(Request $request)
    {
        // 1. Validasi dulu datanya
        $validatedData = $request->validate([
            'nama' => 'required|max:255',
            'hp'   => 'required|min:10|max:13',
        ]);

        // 2. Simpan PAKAI $validatedData (Jangan pakai $request langsung)
        Anggota::create($validatedData);

        // 3. Lempar balik ke halaman tabel
        return redirect('/anggota');
    }
    public function destroy(string $id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();
        return redirect('/anggota');
    }
    public function edit(string $id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('v_anggota.edit', [
            'judul' => 'Edit Data Anggota',
            'edit'  => $anggota // GANTI 'anggota' MENJADI 'edit'
        ]);
    }
    public function update(Request $request, string $id)
    {
        $rules = [
            'nama' => 'required|max:100',
            'hp'   => 'required|min:10|max:13',
        ];

        $validatedData = $request->validate($rules);

        // Proses update data ke database berdasarkan ID
        Anggota::where('id', $id)->update($validatedData);

        return redirect('/anggota');
    }
    /**
     * dan berikutnya terdapat function lainnya
     */
}
