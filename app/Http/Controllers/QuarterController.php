<?php

namespace App\Http\Controllers;

use App\Models\Quarter;
use Illuminate\Http\Request;

class QuarterController extends Controller
{
    public function prueba_tres(){
        
    
        // $quarter = Quarter::with('soldiers.services')->get();

        $quarter = Quarter::find(1);

    return [
        'quarter' => $quarter,
        'soldiers' => $quarter->soldiers,
    ];
    }
}
