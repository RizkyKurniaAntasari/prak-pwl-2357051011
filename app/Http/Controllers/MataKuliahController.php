<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataKuliahModel;

class MataKuliahController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'List mata Kuliah',
            'mks' => MataKuliahModel::all(),
        ];
        return view('list_mk',$data);
    }

    public function create(){
        return view('create_mk',['title' => 'Create Mata Kuliah']);
    }

    public function store(Request $request){
        MataKuliahModel::create([
            'nama_mk' => $request->input('nama_mk'),
            'sks' => $request->input('sks')
        ]);
        return redirect()->to('/mata-kuliah');
    }

    public function edit($id){
        $mk = MataKuliahModel::findOrFail($id);
        return view('edit_mk', ['title' => 'Edit Mata Kuliah', 'mk' => $mk]);
    }

    public function update(Request $request, $id){
        $request->validate([
            'nama_mk' => 'required',
            'sks' => 'required|integer|min:1|max:6',
        ]);

        $mk = MataKuliahModel::findOrFail($id);
        $mk->update([
            'nama_mk' => $request->input('nama_mk'),
            'sks' => $request->input('sks'),
        ]);

        return redirect()->to('/mata-kuliah')->with('success','Data berhasil diperbarui!');
    }

    public function destroy($id){
        $mk = MataKuliahModel::findOrFail($id);
        $mk->delete();
        
        return redirect()->to('/mata-kuliah')->with('success','Data berhasil dihapus!');
    }
}
