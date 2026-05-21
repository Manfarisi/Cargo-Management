<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentItem extends Model
{
    protected $fillable = ['shipment_id', 'name', 'weight', 'quantity', 'price'];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }
}
