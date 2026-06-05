<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // VALIDASI
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // KIRIM EMAIL
        Mail::send([], [], function ($message) use ($data) {
            $message->to('emailkamu@domain.com') // ganti dengan email tujuan
                ->subject('Pesan Kontak Baru')
                ->setBody(
                    "Nama: {$data['name']}<br>Email: {$data['email']}<br>Pesan: {$data['message']}",
                    'text/html'
                );
        });

        // KIRIM RESPON KE FRONTEND
        return response()->json(['message' => 'Pesan berhasil dikirim!']);
    }
}
