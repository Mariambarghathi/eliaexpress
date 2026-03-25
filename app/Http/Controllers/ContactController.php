<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a paginated list of active contacts.
     */
    public function index()
    {
        $contacts = Contact::where('is_active', true)
                           ->latest()
                           ->paginate(10);

        return view('admin.contacts.index', compact('contacts'));
    }

    /**
     * Show the form to create a new contact channel.
     */
    public function create()
    {
        return view('admin.contacts.create');
    }

    /**
     * Store a newly created contact channel in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'channel' => 'required|string|max:50',
            'icon'    => 'required|string|max:100',
            'value'   => 'required|string',
        ]);

        Contact::create($data);

        return redirect()
            ->route('admin.contacts.index')
            ->with('success', 'تم إضافة القناة بنجاح.');
    }

    /**
     * Show the form to edit an existing contact channel.
     */
    public function edit(Contact $contact)
    {
        return view('admin.contacts.edit', compact('contact'));
    }

    /**
     * Update the specified contact channel in storage.
     */
    public function update(Request $request, Contact $contact)
    {
        $data = $request->validate([
            'icon'  => 'required|string|max:100',
            'value' => 'required|string',
        ]);

        $contact->update($data);

        return redirect()
            ->route('admin.contacts.index')
            ->with('success', 'تم تحديث القناة بنجاح.');
    }

    /**
     * "Disable" the specified contact channel (soft delete).
     */
    public function destroy(Contact $contact)
    {
        $contact->update(['is_active' => false]);

        return back()->with('success', 'تم تعطيل القناة.');
    }
}
