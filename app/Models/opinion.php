<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class opinion extends Model
{
    public function stylish(){
        return $this->belongsTo(employee::class ,'stylish_id');
    }
    public function service(){
        return $this->belongsTo(service::class ,'service_id');
    }
}
