<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    //
     public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        // Kirim email
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
        ];

        Mail::to('emailanda@contoh.com')->send(new ContactFormMail($data));

        // Redirect dengan pesan sukses
        return redirect('/contact')->with('success', 'Pesan Anda telah terkirim!');
    }
}
