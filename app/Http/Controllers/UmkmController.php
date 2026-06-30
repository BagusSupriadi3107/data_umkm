<?php

namespace App\Http\Controllers;

use App\Models\JenisUsahaModel;
use App\Models\StatusUsahaModel;
use App\Models\UmkmModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UmkmController extends Controller
{
    public function index()
    {
        $umkm = UmkmModel::with(['jenisUsaha', 'statusUsaha'])->paginate(10);

        return view('umkm.index', ['umkm' => $umkm]);
    }
    public function create()
    {
        $statususaha = StatusUsahaModel::all();
        $jenisusaha = JenisUsahaModel::all();
        return view('umkm.create', compact('statususaha', 'jenisusaha'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_pemilik' => ['required'],
            'nama_usaha' => ['required'],
            'nik' => ['required', 'max:16'],
            'alamat' => ['required'],
            'kontak' => ['required'],
            'su_id' => 'required|exists:statususaha,su_id',
            'ju_id' => 'required|exists:jenisusaha,ju_id',


        ]);
        UmkmModel::create($validatedData);
        return redirect('/umkm')->with('success', 'Berhasil menambah data');
    }
    public function edit($umkm_id)
    {
        $umkm = UmkmModel::FindorFail($umkm_id);
        $jenisusaha = JenisUsahaModel::all();
        $statususaha = StatusUsahaModel::all();

        return view('umkm.edit', [
            'umkm' => $umkm,
            'jenisusaha' => $jenisusaha,
            'statususaha' => $statususaha,
        ]);
    }
    public function update(Request $request, $umkm_id)
{
    $validatedData = $request->validate([
        'nama_pemilik' => ['required'],
        'nama_usaha'   => ['required'],
        'nik'          => ['required', 'max:16'],
        'alamat'       => ['required'],
        'kontak'       => ['required'],
        'ju_id'        => 'required|exists:jenisusaha,ju_id', // benar
        'su_id'        => 'required|exists:statususaha,su_id', // benar
    ]);

    UmkmModel::findOrFail($umkm_id)->update($validatedData);

    return redirect('/umkm')->with('success', 'Berhasil mengubah data');
}
    public function delete($umkm_id)
    {
        $umkm = UmkmModel::where('umkm_id', $umkm_id);
        $umkm->delete();

        return redirect('/umkm')->with('success', 'Berhasil menghapus data');
    }
}
