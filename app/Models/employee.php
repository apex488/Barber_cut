<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class employee extends Model
{
public function cetagory(){
    return $this->belongsTo(cetagory::class, "designation_id");
}
}
