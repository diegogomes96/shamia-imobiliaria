<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\FinancingRequest;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FinancingController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        return view('site.financing.index', compact('settings'));
    }

    public function simulate(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'income_usd' => 'nullable|numeric|min:0',
            'down_payment_usd' => 'nullable|numeric|min:0',
            'desired_price_usd' => 'nullable|numeric|min:0',
            'city_state_us' => 'nullable|string|max:255',
            'citizenship' => 'nullable|string|max:100',
            'message' => 'nullable|string',
        ]);

        $financingRequest = FinancingRequest::create($validated);

        // Send notification email to admin
        try {
            $adminEmail = Setting::get('email', 'admin@shamiamendes.com');
            
            Mail::raw(
                "Nova solicitação de financiamento:\n\n" .
                "Nome: {$validated['name']}\n" .
                "Email: {$validated['email']}\n" .
                "Telefone: {$validated['phone']}\n" .
                "Renda: USD " . ($validated['income_usd'] ?? 'N/A') . "\n" .
                "Entrada: USD " . ($validated['down_payment_usd'] ?? 'N/A') . "\n" .
                "Valor desejado: USD " . ($validated['desired_price_usd'] ?? 'N/A') . "\n" .
                "Cidade/Estado: " . ($validated['city_state_us'] ?? 'N/A') . "\n" .
                "Cidadania: " . ($validated['citizenship'] ?? 'N/A') . "\n" .
                "Mensagem: " . ($validated['message'] ?? 'N/A'),
                function ($message) use ($adminEmail) {
                    $message->to($adminEmail)
                        ->subject('Nova Solicitação de Financiamento');
                }
            );
        } catch (\Exception $e) {
            // Log error but don't fail the request
        }

        return redirect()->back()->with('success', 'Sua solicitação foi enviada com sucesso! Entraremos em contato em breve.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'required|string|max:20',
            'annual_income_usd' => 'nullable|numeric|min:0',
            'down_payment_usd' => 'nullable|numeric|min:0',
            'desired_price_usd' => 'required|numeric|min:0',
        ]);

        FinancingRequest::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? $validated['whatsapp'],
            'income_usd' => $validated['annual_income_usd'] ?? null,
            'down_payment_usd' => $validated['down_payment_usd'] ?? null,
            'desired_price_usd' => $validated['desired_price_usd'],
        ]);

        return redirect()->back()->with('success', 'Sua solicitação foi enviada com sucesso! Entraremos em contato em breve.');
    }
}

