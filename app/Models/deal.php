<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class deal extends Model
{
    public function services(){
    return $this->belongsToMany(
        Service::class, // related model
        'pivots',       // pivot table ka actual name
        'deal_id',      // pivot me deal ka column
        'service_id'    // pivot me service ka column
    );
}
}
