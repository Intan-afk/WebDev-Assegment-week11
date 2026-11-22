<?php

use Illuminate\Support\Facades\Route;
use App\Models\About;
use App\Models\Post;
use App\Models\Hobi;
use App\Models\Skill;

Route::get('/', function () {
    return view('partials.home', [
        'nama' => About::first()->name ?? 'Adhara',
        'hobi' => Hobi::all(),
    ]);
})->name('home');

Route::get('/about', function () {
    $table_about = About::all();
    $table_skills = Skill::all();

    return view('partials.about', 
        compact('table_about', 'table_skills'));
})->name('about');

Route::get('/blog', function () {
    return view('partials.blog', [
        'posts' => Post::latest()->get(),
    ]);
})->name('blog');

Route::get('/contact', function () {
    return view('partials.contact', [
        'kontak' => [
            [
                'nama' => 'Instagram',
                'teks' => '@iadhara',
                'url' => 'https://www.instagram.com/iadhara/',
            ],
            [
                'nama' => 'Email',
                'teks' => 'itangkelangi@student.ciputra.ac.id',
                'url' => 'mailto:itangkelangi@student.ciputra.ac.id',
            ],
            [
                'nama' => 'YouTube',
                'teks' => 'Tonton video saya',
                'url' => 'https://youtu.be/yDJGi-jUPLg?si=RycaXRVL9x9zwyJ5',
            ],
        ],
    ]);
})->name('contact');
