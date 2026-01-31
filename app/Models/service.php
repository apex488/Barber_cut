<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class service extends Model
{
    public function cetagory(){

        return $this->belongsTo(cetagory::class , "cetagory_id");
    }        
    public function employee(){
        return $this->belongsTo(employee::class , "stylish_id");
    }
    public function deals(){
    return $this->belongsToMany(
        Deal::class,
        'pivots',      // pivot table ka actual name
        'service_id',  // pivot me service ka column
        'deal_id'      // pivot me deal ka column
    );
}
}
