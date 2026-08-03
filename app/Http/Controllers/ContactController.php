<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        // Nanti bisa disimpan ke database atau dikirim ke email

        return back()->with('success', 'Pesan berhasil dikirim.');
    }
}