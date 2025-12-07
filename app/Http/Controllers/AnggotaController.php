<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

class AnggotaController extends Controller

#all(), create(), find()
#kalo standart laravel sekarang memakai diatas 
{
    var $data;

    public function __construct()
    {
        $this->data['opt_progdi'] = [
            '' => 'Pilih salah satu',
            'Teknik informatika' => 'Teknik informatika',
            'Ilmu komunikasi' => 'Ilmu komunikasi',
            'Sistem informasi' => 'Sistem informasi'
           
        
        ];
    }

   public function index(Anggota $Anggota)
{
    $data = [
        'query' => $Anggota->paginate(5), // <--- pagination ditambahkan
        'opt_progdi' => $this->data['opt_progdi']
    ];

    return view('anggota.list', $data);
}


    public function add_new()
    {
        $data = [
            'is_update' => 0,
            'opt_progdi' => $this->data['opt_progdi']
        ];

        return view('anggota.add', $data);
    }

    public function save(anggota $buku, Request $request)
    {
         $validated = $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'progdi' => 'required',
        ]);
        $data = [
            'nim' => $request->input('nim'),
            'nama' => $request->input('nama'),
            'progdi' => $request->input('progdi')
        ];

        $is_update = $request->input('is_update');

        if ($is_update == 0) {
            $buku->insert_record($data);
        } else {
            $id = $request->input('id_anggota');
            $buku->update_by_id($data, $id);
        }

        return redirect('anggota');
    }
    public function edit($id, Anggota $anggota)
    {
        $data =[
            'query' => $anggota->get_records($id)->first(),
            'is_update' => 1,
            'opt_progdi' => $this ->data["opt_progdi"]
        ];
        return view('anggota.edit', $data);
    }
    public function delete($id, Anggota $anggota)
    {
        $anggota->delete_by_id($id);
        return redirect('anggota');
    }
}
