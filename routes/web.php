<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Kios API berjalan';
});

Route::get('/kios-ui', function () {
    return view('kios-ui');
});
