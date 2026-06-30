<?php

namespace App\Http\Controllers;

use App\Models\StatusUsahaModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatusUsahaController extends Controller
{
    public function index()
    {
        $statususaha = DB::table('statususaha')->paginate(10);
        return view('statususaha.index', ['statususaha' => $statususaha]);
    }
    public function create()
    {
        return view('statususaha.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'status_usaha' => ['required'],
        ]);
        StatusUsahaModel::create($validatedData);
        return redirect('/statususaha')->with('success', 'Berhasil menambah data');
    }
    public function edit($su_id)
    {
        $statususaha = StatusUsahaModel::FindorFail($su_id);

        return view('statususaha.edit', [
            'statususaha' => $statususaha,
        ]);
    }
    public function update(Request $request, $su_id)
    {
        $validatedData = $request->validate([
            'status_usaha' => ['required'],
        ]);
        StatusUsahaModel::findOrFail($su_id)->update($validatedData);

        return redirect('/statususaha')->with('success', 'Berhasil mengubah data');
    }
    public function delete($su_id)
    {
        $statususaha = StatusUsahaModel::where('su_id', $su_id);
        $statususaha->delete();

        return redirect('/statususaha')->with('success', 'Berhasil menghapus data');
    }
}
