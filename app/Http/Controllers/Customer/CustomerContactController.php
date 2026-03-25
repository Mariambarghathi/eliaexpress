<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Contact;

class CustomerContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::where('is_active', true)->latest()->get();
        return view('customer.contact', compact('contacts'));
    }
}
