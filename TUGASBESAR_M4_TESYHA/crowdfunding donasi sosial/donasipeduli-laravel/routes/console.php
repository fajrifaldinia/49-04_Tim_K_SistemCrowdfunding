<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about-project', function () {
    $this->comment('DonasiPeduli - Pengelolaan Bank dan Rekening Donasi');
})->purpose('Menampilkan informasi singkat project');
