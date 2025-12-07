<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User_m extends Authenticatable
{
    use HasFactory;

    protected $table = 'tbl_user';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    // Pakai username untuk login, bukan email
    public function getAuthIdentifierName()
    {
        return 'username';
    }
}
