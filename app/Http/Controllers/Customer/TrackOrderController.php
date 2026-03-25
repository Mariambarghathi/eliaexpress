<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\HeavyOrder; // Import HeavyOrder model

class TrackOrderController extends Controller
{
    public function index()
    {
        return view('customer.track-order');
    }

    public function track(Request $request)
    {
        $request->validate([
            'order_code' => 'required|string',
        ]);

        // Search in orders table
        $order = Order::where('order_number', $request->order_code)->first();

        // If not found, search in heavy_orders table
        if (!$order) {
            $order = HeavyOrder::where('order_number', $request->order_code)->first();
        }

        return view('customer.track-order', compact('order'));
    }
}
