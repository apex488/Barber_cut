<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cetagory extends Model
{
    public function employee(){
        return $this->belongsTo(employee::class);
    }
}
