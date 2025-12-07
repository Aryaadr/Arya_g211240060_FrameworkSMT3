<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku_m;
use App\Models\Anggota;
use App\Models\Pinjam_m;
use Illuminate\Support\Facades\DB;

class PinjamController extends Controller
{
    // 🔹 Tampilkan daftar pinjam
   public function index()
{
    $data = DB::table('pinjam')
        ->leftJoin('mst_anggota', 'pinjam.id_anggota', '=', 'mst_anggota.id_anggota')
        ->leftJoin('mst_buku', 'pinjam.id_buku', '=', 'mst_buku.id_buku')
        ->select(
            'pinjam.*',
            'mst_anggota.nama as nama_anggota',
            'mst_buku.Judul as judul_buku'
        )
        ->paginate(5); // ← tambahkan pagination di sini

    return view('pinjam.list', compact('data'));
}


    // 🔹 Form tambah pinjam
    public function add(Buku_m $buku, Anggota $anggota)
    {
        $data = [
            'optanggota' => $anggota->opt_anggota(),
            'optbuku' => $buku->opt_buku()
        ];
        return view('pinjam.add', $data);
    }

    // 🔹 Simpan pinjam baru
    public function save(Pinjam_m $pinjam, Request $request)
    {
        $validated = $request->validate([
            'id_anggota' => 'required',
            'id_buku' => 'required',
            'tgl_pinjam' => 'required',
            'tgl_kembali' => 'required',
        ]);

        $data = [
            'id_anggota' => $request->input('id_anggota'),
            'id_buku' => $request->input('id_buku'),
            'tgl_pinjam' => $request->input('tgl_pinjam'),
            'tgl_kembali' => $request->input('tgl_kembali'),
        ];

        $pinjam->insert_record($data);
        return redirect('pinjam')->with('success', 'Data pinjam berhasil disimpan!');
    }

    // 🔹 Form edit pinjam
    public function edit($id)
    {
        $pinjam = DB::table('pinjam')->where('id_pinjam', $id)->first();
        $anggota = DB::table('mst_anggota')->get();
        $buku = DB::table('mst_buku')->get();

        return view('pinjam.edit', compact('pinjam', 'anggota', 'buku'));
    }

    // 🔹 Update data pinjam
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'id_anggota' => 'required',
            'id_buku' => 'required',
            'tgl_pinjam' => 'required',
            'tgl_kembali' => 'required',
        ]);

        DB::table('pinjam')->where('id_pinjam', $id)->update([
            'id_anggota' => $request->input('id_anggota'),
            'id_buku' => $request->input('id_buku'),
            'tgl_pinjam' => $request->input('tgl_pinjam'),
            'tgl_kembali' => $request->input('tgl_kembali'),
        ]);

        return redirect('pinjam')->with('success', 'Data pinjam berhasil diubah!');
    }

    // 🔹 Hapus data pinjam
    public function delete($id)
    {
        DB::table('pinjam')->where('id_pinjam', $id)->delete();
        return redirect('pinjam')->with('success', 'Data pinjam berhasil dihapus!');
    }
}
