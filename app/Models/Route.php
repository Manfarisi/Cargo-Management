<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $fillable = ['origin', 'destination', 'duration_days', 'price'];

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }
}
