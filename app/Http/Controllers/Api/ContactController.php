<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // GET /api/contacts
    public function index()
    {
        return response()->json(Contact::all());
    }

    // GET /api/contacts/{contact}
    public function show(Contact $contact)
    {
        return response()->json($contact);
    }

    // POST /api/contacts
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:contacts',
            'phone' => 'nullable|string|max:20',
        ]);

        $contact = Contact::create($validated);

        return response()->json($contact, 201);
    }

    // PUT /api/contacts/{contact}
    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'name'  => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:contacts,email,' . $contact->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $contact->update($validated);

        return response()->json($contact);
    }

    // DELETE /api/contacts/{contact}
    public function destroy(Contact $contact)
    {
        $contact->delete();

        return response()->json(null, 204);
    }
}
