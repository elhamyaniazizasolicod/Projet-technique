<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SommeController extends Controller
{
    public function calculer($x, $y)
    {
        $somme = $x + $y;

        return view('somme', compact('x', 'y', 'somme'));
    }
}

