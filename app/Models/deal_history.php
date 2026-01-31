<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class deal_history extends Model
{
    public function deal(){
        return $this->belongsTo(deal::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
