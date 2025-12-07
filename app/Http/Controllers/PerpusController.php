<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerpusController extends Controller
{
    public function index()
    {
        return view('perpus.main');
    }
    public function login()
    {
        return view('perpus.login');
    }
      public function buku()
    {
        return view('buku.list');
    }

    public function anggota()
    {
        return view('anggota.list');
    }

    public function pinjam()
    {
        return view('perpus.pinjam');
    }
}
