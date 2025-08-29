<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperacionController extends Controller
{
    public function suma($a,$b){
        $resultado=$a + $b;
        return "El resultado de la suma es: $resultado";

    }

}
