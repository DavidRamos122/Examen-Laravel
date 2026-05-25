<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function prueba_cuatro(){
        
    
        // $service = Service::with('soldiers.company')->get();
        // $service = Service::with('soldiers.armyCorp')->get();
        // $service = Service::with('soldiers.quarter')->get();

        $service = Service::find(1);

    return [
        'service' => $service,
        'soldiers' => $service->soldiers,
    ];
    }
}
