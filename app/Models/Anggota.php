<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;
   protected $table = 'mst_anggota';
    protected $primaryKey = 'id_anggota';
    public $timestamps = false;

    function get_records($criteria='')
 {
    $result = self ::select('*')
    ->when($criteria, function ($query,$criteria){
        return $query->where('id_anggota',$criteria);
    })
    ->get();
    return $result;
}   
    function insert_record($data)
    {
     $result = self :: insert($data);   
    return $result;
    }
    function update_by_id($data,$id)
    {
        $result = self::where('id_anggota',$id)
            ->update($data);
        return $result;    
    }
    function delete_by_id($id)
    {
    $result = self::where('id_anggota',$id)
        ->delete();
    return $result;
    }
    function opt_Anggota()
    {
        $result = self::select('id_anggota','nim','nama')
        ->get();
        foreach ($result as $row )
            {
                $rowAnggota[$row->id_anggota]=$row->nim."-".$row->nama;
            }
            return $rowAnggota;
            
    }
}
