<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\TiendasController;

class TiendasController extends Controller
{
    public function tiendas()
    {
        return view('layouts.tiendas');
    }
}


