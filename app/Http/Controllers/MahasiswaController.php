<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $datas = Mahasiswa::all();
        return view('datamahasiswa', compact('datas'));
    }

     public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(request $request)
    {
        Mahasiswa::create($request->all());

        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Di Tambahkan!');
    }

    public function getmahasiswa($id)
    {
       $data = Mahasiswa::findOrFail($id);
       
       return view('tampildata', compact('data'));
    }

    public function editdata(request $request, $id)
    {
       $data = Mahasiswa::findOrFail($id);

       $data->update($request->all());
       return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Di Edit!');
    }

    public function hapusdata($id)
    {
       $data = Mahasiswa::findOrFail($id);

       $data->delete();
       return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Di Hapus!');
    }

}