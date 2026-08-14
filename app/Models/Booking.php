<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'client_id',
        'booking_date',
        'message',
    ];

    // La réservation appartient à un client
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    // La réservation est pour un service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
