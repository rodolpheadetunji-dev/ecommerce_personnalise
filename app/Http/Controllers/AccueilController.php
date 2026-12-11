<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccueilController extends Controller
{
    public function index()
{
    return view('boutique.accueil'); // remplacez par le nom réel de votre vue Blade
}
}
