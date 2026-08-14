<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // client, worker, admin
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Un ouvrier peut avoir plusieurs services
    public function services()
    {
        return $this->hasMany(Service::class, 'user_id');
    }

    // Un client peut faire plusieurs réservations
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'client_id');
    }

    // Un client peut laisser plusieurs avis
    public function reviews()
    {
        return $this->hasMany(Review::class, 'client_id');
    }
}
