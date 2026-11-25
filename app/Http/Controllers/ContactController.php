<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        Mail::to('redazione@casaestile.local')->send(new ContactMessageMail($validated));

        return redirect()
            ->route('contacts.create')
            ->with('success', 'Messaggio inviato correttamente! Controlla la tua inbox su Mailtrap.');
    }
}