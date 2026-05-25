<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function prueba_dos(){
        
    
        // $company = Company::with('soldiers.services')->get();

        $company = Company::find(1);

    return [
        'company' => $company,
        'soldiers' => $company->soldiers,
    ];
    }
}
