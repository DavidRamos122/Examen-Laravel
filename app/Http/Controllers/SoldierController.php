<?php

namespace App\Http\Controllers;

use App\Models\Soldier;
use Illuminate\Http\Request;

class SoldierController extends Controller
{
    public function prueba_cinco(){
        
    
        // $soldier = Soldier::with('company')->get();
        // $soldier = Soldier::with('armyCorp')->get();
        // $soldier = Soldier::with('quarter')->get();

        $soldier = Soldier::find(1);

    return [
        'soldier' => $soldier,
        'services' => $soldier->services,
    ];
    }
}
