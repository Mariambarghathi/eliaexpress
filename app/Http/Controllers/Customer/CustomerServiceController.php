<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Service;

class CustomerServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get();
        return view('customer.services', compact('services'));
    }


}
