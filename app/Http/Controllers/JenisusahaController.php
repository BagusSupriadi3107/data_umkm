<?php

namespace App\Http\Controllers;

use App\Models\JenisUsahaModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JenisusahaController extends Controller
{
    public function index()
    {
        $jenisusaha = DB::table('jenisusaha')->paginate(10);
        return view('jenisusaha.index', ['jenisusaha' => $jenisusaha]);
    
    }
    public function create()
    {
        return view('jenisusaha.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'jenis_usaha' => ['required'],            
        ]);
        JenisUsahaModel::create($validatedData);
        return redirect('/jenisusaha')->with('success','Berhasil menambah data');
    }
    public function edit($ju_id){
        $jenisusaha = JenisUsahaModel::FindorFail($ju_id);

        return view('jenisusaha.edit', [
            'jenisusaha' => $jenisusaha,
        ]);
    }
    public function update(Request $request, $ju_id)
    {
        $validatedData = $request->validate([
            'jenis_usaha' => ['required'],
        ]);
        JenisUsahaModel::findOrFail($ju_id)->update($validatedData);

        return redirect('/jenisusaha')->with('success','Berhasil mengubah data');
    }
    public function delete($ju_id){
        $jenisusaha = JenisUsahaModel::where('ju_id', $ju_id);
        $jenisusaha->delete();

        return redirect('/jenisusaha')->with('success','Berhasil menghapus data');
    }

}
