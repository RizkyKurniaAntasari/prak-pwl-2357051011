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
        return redirect()->to('/matakuliah');
    }
}
