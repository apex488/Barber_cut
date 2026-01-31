<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class appointment extends Model
{
    public function service(){
        return $this->belongsTo(service::class);
    }
    public function employee(){
        return $this->belongsTo(employee::class , 'stylish_id');
    }
}
