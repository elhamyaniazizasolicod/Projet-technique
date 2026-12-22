<?php

namespace App\Http\Controllers;
use App\service\SommeService;

class SommeController extends Controller{
    public function calculer( $x,$y,SommeService $somme){
        $x=3;
        $y =2;
        $result = $somme->somme($x,$y);

        return view('somme',['x'=>$x,
        'y'=>$y,
        'result'=>$result]) ;
    }
}