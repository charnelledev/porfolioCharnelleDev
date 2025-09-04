<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail; // si tu envoies un mail

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // Exemple : envoyer un mail ou stocker en BDD
        // Mail::to('toi@example.com')->send(new ContactMail($validated));

        return redirect()->back()->with('success', 'Message envoyé !');
    }
}
