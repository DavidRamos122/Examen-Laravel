<?php

namespace App\Http\Controllers;

use App\Models\ArmyCorp;
use Illuminate\Http\Request;

class ConsultasController extends Controller
{
    public function consultas(){

        // $armyCorp = Soldier::with('services')->get();
        // return $armyCorp;
        
        $armyCorp = ArmyCorp::with('soldiers.services')->get();
        return $armyCorp;
    }
}
