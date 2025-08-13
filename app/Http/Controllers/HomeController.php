<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Informasi;
use App\Models\Kemampuan;
use App\Models\Projek;


class HomeController extends Controller
{
public function index()
{
    $informasi = Informasi::first();
    $kemampuans = Kemampuan::all();
    $projek = Projek::all(); // Tambahan bagian projek

    return view('welcome', compact('informasi', 'kemampuans', 'projek'));
}


}
