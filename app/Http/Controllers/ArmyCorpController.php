<?php

namespace App\Http\Controllers;

use App\Models\ArmyCorp;
use Illuminate\Http\Request;

class ArmyCorpController extends Controller
{
    public function prueba(){
        
    
        // $armyCorp = ArmyCorp::with('soldiers.services')->get();

        $armyCorp = ArmyCorp::find(1);

    return [
        'armyCorp' => $armyCorp,
        'soldiers' => $armyCorp->soldiers,
    ];
    }

}
