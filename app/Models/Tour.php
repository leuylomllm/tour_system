<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type_id', 'description', 'price', 'start_date', 'end_date', 'status'];


    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
    // == 0 = not deleted, 1 = deleted
    public function scopeActive($query)
    {
        return $query->where('is_deleted', 0);
    }

    // == Relation : tour has many bookings ==
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function type()
    {
        return $this->belongsTo(TourType::class);
    }

    
}
