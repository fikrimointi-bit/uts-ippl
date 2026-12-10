<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Zona Waktu
    |--------------------------------------------------------------------------
    |
    | Seluruh tanggal ujian dan tanggal mulai dihitung pada zona waktu ini.
    |
    */

    'timezone' => 'Asia/Makassar',

    /*
    |--------------------------------------------------------------------------
    | Bobot Skor
    |--------------------------------------------------------------------------
    |
    | Skor harian sebuah mata kuliah dihitung dengan rumus:
    |
    |   skor = kesulitan x (1 + proximity_weight / hari_menuju_ujian)
    |
    | proximity_weight = 1 berarti ujian besok memberi skor dua kali lipat
    | dibandingkan kesulitan dasarnya.
    |
    */

    'proximity_weight' => 1.0,

    /*
    |--------------------------------------------------------------------------
    | Pembulatan
    |--------------------------------------------------------------------------
    |
    | Durasi per mata kuliah dibulatkan ke kelipatan menit ini. Selisih
    | pembulatan diberikan kepada mata kuliah dengan skor tertinggi agar
    | total harian tetap tepat.
    |
    */

    'rounding_minutes' => 15,

    /*
    |--------------------------------------------------------------------------
    | Batas Input
    |--------------------------------------------------------------------------
    */

    'max_courses' => 8,

    'difficulty' => [
        'min' => 1,
        'max' => 5,
    ],

    'hours_per_day' => [
        'min' => 1,
        'max' => 12,
    ],

    /*
    |--------------------------------------------------------------------------
    | Palet Warna Mata Kuliah
    |--------------------------------------------------------------------------
    |
    | Setiap mata kuliah mendapat satu warna badge berdasarkan urutan input.
    | Nilai di sini dipetakan ke kelas Tailwind di tampilan.
    |
    */

    'colors' => [
        'indigo',
        'violet',
        'sky',
        'emerald',
        'amber',
        'rose',
        'cyan',
        'fuchsia',
    ],

];
