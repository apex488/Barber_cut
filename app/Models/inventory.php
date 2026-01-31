<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class inventory extends Model
{
   public function supplier(){
    return $this->belongsTo(supplier::class , 'supplier_id');
   }
   public function category(){
    return $this->belongsTo(cetagory::class , 'category_id');
   }
}
