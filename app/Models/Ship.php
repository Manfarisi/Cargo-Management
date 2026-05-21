<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ship extends Model
{
    protected $fillable = ['name', 'capacity', 'status'];

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }
}
