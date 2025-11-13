<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InformationController extends Controller
{
    public function visiMisi()
    {
        return view('information.visi-misi');
    }

    public function fasilitas()
    {
        return view('information.fasilitas');
    }

    public function prestasi()
    {
        return view('information.prestasi');
    }

    public function ekstrakurikuler()
    {
        return view('information.ekstrakurikuler');
    }
}
