<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index()
    {
        return view('tracking.index');
    }

    public function track(Request $request)
    {
        $request->validate([
            'tracking_code' => 'required|string',
        ]);

        $shipment = Shipment::with(['customer', 'ship', 'route', 'items'])
            ->where('tracking_code', $request->tracking_code)
            ->first();

        return view('tracking.index', compact('shipment'));
    }
}