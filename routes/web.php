<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home.index');
Route::view('/profil', 'profil.index');
Route::view('/simpanan', 'simpanan.index');
Route::view('/pinjaman', 'pinjaman.index');
Route::view('/pengajuan', 'pengajuan.index');
Route::view('/kontak', 'kontak.index');