<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'tour_id',
        'customer_name',
        'customer_email',
        'people_count',
        'total_price',
    ];

    // == Relation : booking belongs to a tour ==
    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }
}
