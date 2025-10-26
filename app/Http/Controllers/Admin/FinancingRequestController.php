<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancingRequest;
use Illuminate\Http\Request;

class FinancingRequestController extends Controller
{
    public function index()
    {
        $requests = FinancingRequest::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.financing.index', compact('requests'));
    }

    public function show(FinancingRequest $financingRequest)
    {
        return view('admin.financing.show', compact('financingRequest'));
    }

    public function updateStatus(Request $request, FinancingRequest $financingRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,responded',
            'notes' => 'nullable|string',
        ]);

        $financingRequest->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $financingRequest->notes,
            'responded_at' => $validated['status'] === 'responded' ? now() : $financingRequest->responded_at,
        ]);

        return redirect()->back()->with('success', 'Status atualizado com sucesso!');
    }

    public function destroy(FinancingRequest $financingRequest)
    {
        $financingRequest->delete();

        return redirect()->route('admin.financing.index')
            ->with('success', 'Solicitação excluída com sucesso!');
    }
}

