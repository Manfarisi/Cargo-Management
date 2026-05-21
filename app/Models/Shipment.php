<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $fillable = [
    'tracking_code', 'customer_id', 'ship_id',
    'route_id', 'user_id', 'status',
    'departure_date', 'arrival_date', 'total_price', 'notes'
];

public function customer() { return $this->belongsTo(Customer::class); }
public function ship()     { return $this->belongsTo(Ship::class); }
public function route()    { return $this->belongsTo(Route::class); }
public function items()    { return $this->hasMany(ShipmentItem::class); }
}
