<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        // Salvar mensagem no banco de dados
        $contact = Contact::create($validated);

        // Send email to admin
        try {
            $adminEmail = Setting::get('email', 'admin@shamiamendes.com');
            
            Mail::raw(
                "Nova mensagem de contato:\n\n" .
                "Nome: {$validated['name']}\n" .
                "Email: {$validated['email']}\n" .
                "Telefone: " . ($validated['phone'] ?? 'N/A') . "\n\n" .
                "Mensagem:\n{$validated['message']}",
                function ($message) use ($adminEmail) {
                    $message->to($adminEmail)
                        ->subject('Nova Mensagem de Contato');
                }
            );
        } catch (\Exception $e) {
            // Log error but don't fail the request
        }

        return redirect()->back()->with('success', 'Mensagem enviada com sucesso! Entraremos em contato em breve.');
    }

    public function store(Request $request)
    {
        return $this->send($request);
    }
}

