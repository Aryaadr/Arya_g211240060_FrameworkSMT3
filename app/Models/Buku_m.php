<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku_m extends Model
{
    use HasFactory;
   protected $table = 'mst_buku';
    protected $primaryKey = 'ID_Buku';
    public $timestamps = false;

    function get_records($criteria='',$perPage = null)
 {
    //tadinya $result ganti jadi $query
    $query = self ::select('*')
    ->when($criteria, function ($query,$criteria){
        return $query->where('ID_Buku',$criteria);
    });
    if($perPage){
        return $query ->paginate($perPage);
    }
   
    return $query ->get();
}   
    function insert_record($data)
    {
     $result = self :: insert($data);   
    return $result;
    }
    function update_by_id($data,$id)
    {
        $result = self::where('ID_Buku',$id)
            ->update($data);
        return $result;    
    }
    function delete_by_id($id)
    {
    $result = self::where('ID_Buku',$id)
        ->delete();
    return $result;
    }
      function opt_Buku()
    {
        $result = self::select('Id_Buku','judul','pengarang')
        ->get();
        foreach ($result as $row )
            {
                $rowBuku[$row->Id_Buku]=$row->judul."-".$row->pengarang;
            }
            return $rowBuku;
            
    }
}
