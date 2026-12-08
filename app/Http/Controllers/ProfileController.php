<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
{
    $profiel = [
        'naam' => 'Sam',
        'opleiding' => 'Software Developer',
        'leerjaar' => 2,
        'beschikbaar' => true
    ];
    return view('profiel', [
        'profiel' => $profiel
    ]);
}
}
