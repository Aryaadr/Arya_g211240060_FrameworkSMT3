<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku_m;

class BukuController extends Controller
{
    var $data;

    public function __construct()
    {
        $this->data['opt_kategori'] = [
            '' => 'Pilih salah satu',
            'novel' => 'Novel',
            'Komik' => 'Komik',
            'Kamus' => 'Kamus',
            'pemograman' => 'pemrograman',
            'Teori'  =>'Teori'
        
        ];
    }

    public function index(Buku_m $buku)
    {
        $data = [
            'query' => $buku->get_records('',5),
            'opt_kategori' => $this->data['opt_kategori']
        ];

        return view('buku.list',$data);
    }

    public function add_new()
    {
        $data = [
            'is_update' => 0,
            'opt_kategori' => $this->data['opt_kategori']
        ];

        return view('buku.add', $data);
    }

    public function save(Buku_m $buku, Request $request)
    {
        $validated = $request->validate([
            'Judul' => 'required',
            'Pengarang' => 'required',
            'Kategori' => 'required',
        ]);
        $data = [
            'Judul' => $request->input('Judul'),
            'Pengarang' => $request->input('Pengarang'),
            'Kategori' => $request->input('Kategori')
        ];

        $is_update = $request->input('is_update');

        if ($is_update == 0) {
            $buku->insert_record($data);
        } else {
            $id = $request->input('id');
            $buku->update_by_id($data, $id);
        }

        return redirect('buku');
    }
    public function edit($id, Buku_m $buku)
    {
        $data =[
            'query' => $buku->get_records($id)->first(),
            'is_update' => 1,
            'opt_kategori' => $this ->data["opt_kategori"]
        ];
        return view('buku.edit', $data);
    }
    public function delete($id, Buku_m $buku)
    {
        $buku->delete_by_id($id);
        return redirect('buku');
    }
}
