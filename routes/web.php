<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('info', function () {
    return view('info',['prodi' =>'TI']);
});
Route::get('/ftik', function () {
    return view('ftik');
});

use App\Http\Controllers\InfoController;
Route::get('/info/{kd}',[InfoController::class,'infoMhs']);
/*
Route::get('/buku',function(){
    return view('add',[
    'is_update'=>0,
    'optkategori'=>[
        ''=>'pilih salah satu',
        'novel'=>'Novel',
        'komik'=>'Komik',
        'kamus'=>'Kamus',
        'Program'=>'Pemograman'
    ]

    ]);
});
*/
use App\Http\Controllers\BukuController;
Route::get('/buku',[BukuController::class, 'index']);
Route::get('/buku/add',[BukuController::class, 'add_new']);
Route::post('/buku/save',[BukuController::class, 'save']);
Route::get('/buku/edit/{id}',[BukuController::class, 'edit']);
Route::get('/buku/delete/{id}',[BukuController::class, 'delete']);

use App\Http\Controllers\AnggotaController;

Route::get('/anggota', [AnggotaController::class, 'index']);
Route::get('/anggota/add', [AnggotaController::class, 'add_new']);
Route::post('/anggota/save', [AnggotaController::class, 'save']);
Route::get('/anggota/edit/{id}', [AnggotaController::class, 'edit']);
Route::get('/anggota/delete/{id}', [AnggotaController::class, 'delete']);

/*Route::get('/pinjam', function(){
    return view('pinjam.add',[
        'optanggota' =>[
            '' =>'-Pilih salah satu-',
            '1'=>"G.211.24.0089 - Endang",
            '2'=>"G.211.24.0002 - Angga",
            '3'=>"G.211.24.0003 - rizki",
        ],
        'optbuku'=>[
            ''=>'Pilih salah satu',
            '1'=>"Donald Bebek - Agus Owek",
            '2'=>"UML - Rosa",
            '3'=>"Pemograman we - April",
        ],
    ]);
});
*/
use App\Http\Controllers\PinjamController;

Route::get('pinjam', [PinjamController::class, 'index']); // list pinjam
Route::get('pinjam/add', [PinjamController::class, 'add'])->name('pinjam.add');
Route::post('pinjam/save', [PinjamController::class, 'save']);
Route::get('pinjam/edit/{id}', [PinjamController::class, 'edit']);
Route::post('pinjam/update/{id}', [PinjamController::class, 'update']);
Route::get('pinjam/delete/{id}', [PinjamController::class, 'delete']);


/*Route::get('/perpus', function(){
    return view('perpus.main');
});
*/
// use App\Http\Controllers\PerpusController;
// Route::get('/perpus',[PerpusController::class,'index']);

// /*Route::get('/login',function(){
//     return view('perpus.login');
// });*/

// Route::get('/login',[PerpusController::class,'login']);

// use App\Http\Controllers\LoginController;
// Route::post('/login',[LoginController::class,'authenticate']);
// Route::get('/logout',[LoginController::class,'logout']);

use App\Http\Controllers\PerpusController;
use App\Http\Controllers\LoginController;

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [LoginController::class, 'authenticate'])
    ->name('login.submit');

Route::middleware('auth')->group(function () {
    Route::get('/perpus', [PerpusController::class, 'index']);
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
});

