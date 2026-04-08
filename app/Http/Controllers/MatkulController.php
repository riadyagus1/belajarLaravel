<?php

namespace App\Http\Controllers;

use App\Models\Matkul;
use Illuminate\Http\Request;

class MatkulController extends Controller
{
    public function index()
    {
        //$data_matkul = Matkul::all();
        $data_matkul = Matkul::where('prodi', 'TRPL')->get();

        return view('matkul_index', compact('data_matkul'));
    }
}
