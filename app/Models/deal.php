<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class deal extends Model
{
    public function services(){
    return $this->belongsToMany(
        Service::class, 
        'pivots',       
        'deal_id',      
        'service_id'    
    );
}
}
