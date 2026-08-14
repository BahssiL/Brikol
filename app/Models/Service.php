<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'price',
        'location',
        'user_id',
        'is_approved', // true/false
    ];

    // Le service appartient à un ouvrier
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un service peut avoir plusieurs réservations
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Un service peut avoir plusieurs avis
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
