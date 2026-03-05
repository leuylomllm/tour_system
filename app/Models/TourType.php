<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourType extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'status'
    ];

     // == Relation : tour type has many tours ==
     public function tours()
     {
         return $this->hasMany(Tour::class);
     }

     
}
