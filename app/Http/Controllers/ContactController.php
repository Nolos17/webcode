<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:50',
            'message' => 'required|string',
        ]);

        // Guardar en la base de datos
        $message = ContactMessage::create($data);

        // Enviar correo
        //$settings = Setting::first();
        $adminEmail = $settings->email ?? config('mail.from.address');

        Mail::send('emails.contact', ['data' => $data], function ($mail) use ($adminEmail) {
            $mail->to($adminEmail)
                 ->subject('Nuevo mensaje de contacto');
        });

        return response()->json([
            'success' => true,
            'message' => 'Gracias por contactarte, te responderé pronto.'
        ]);
    }
}
