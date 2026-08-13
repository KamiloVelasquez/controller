<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MatrizDataController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function tiendas()
    {
        return view('tiendas');
    }
}


