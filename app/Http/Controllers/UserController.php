<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\UserModel;

class UserController extends Controller
{
    public $UserModel;
    public $KelasModel;

    public function index(){
        $data = [
            'title' => 'List User',
            'user' => $this->UserModel->getUser()
        ];
        return view('list_user', $data);
    }

    public function __construct(){
        $this->UserModel = new UserModel();
        $this->KelasModel = new Kelas();
    }

    public function create(){
        $kelasModel = new Kelas();
        $Kelas = $kelasModel->getKelas();
        $data =[
            'title' => 'Create User',
            'kelas' => $Kelas
        ];
        return view('create_user', $data);
    }    

    public function store(Request $request){
        $this->UserModel->create([
            'nama'=> $request->input('nama'),
            'nim'=> $request->input('nim'),
            'kelas_id'=> $request->input('kelas_id')
        ]);
        return redirect()->to('/user');
    }
}
