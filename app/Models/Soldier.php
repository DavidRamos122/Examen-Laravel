<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soldier extends Model
{
    use HasFactory;

    public function armyCorp(){
        return $this->belongsTo('App\Models\ArmyCorp');
    }

    public function company(){
        return $this->belongsTo('App\Models\Company');
    }

    public function quarter(){
        return $this->belongsTo('App\Models\Quarter');
    }

    public function services(){
        return $this->belongsToMany('App\Models\Service');
    }
}
