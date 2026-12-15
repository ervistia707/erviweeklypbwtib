<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('Home',[
        "title"=> "Home",
    ]);

});


Route::get('/contact', function () {
    return view('Contact', [
        "title"=> "Contact",
    ]);

});

Route::get('/profile', function () {
    return view('Profile', [
        "title"=> "Profile",
        "name" => "Ervistia",
        "nim" =>13242520067,
        "prodi" => "Teknologi Informasi",
        "gambar"    => "epii.jpeg",
    ]);
    
});



Route::get('/berita', [BeritaController::class, 'tampilBerita']); 
Route::get('/berita/{slug}', [BeritaController::class, 'getBerita']);

Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa');
///insert
Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa'])->name('tambahmahasiswa');
Route::post('/insertmahasiswa', [MahasiswaController::class, 'insertmahasiswa'])->name('insertmahasiswa');
///edit
Route::get('/tampildata/{id}', [MahasiswaController::class, 'getmahasiswa'])->name('tampildata');  
Route::post('/editdata/{id}', [MahasiswaController::class, 'editdata'])->name ('editdata');
///delete
Route::get('/hapusdata/{id}', [MahasiswaController::class, 'hapusdata'])->name ('hapusdata');