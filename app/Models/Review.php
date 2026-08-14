<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'client_id',
        'rating',
        'comment',
    ];

    // L'avis appartient à un client
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    // L'avis concerne un service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
