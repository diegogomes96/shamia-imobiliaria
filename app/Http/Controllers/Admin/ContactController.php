<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::orderBy('created_at', 'desc')->paginate(15);
        $unreadCount = Contact::unread()->count();
        
        return view('admin.contacts.index', compact('contacts', 'unreadCount'));
    }

    public function show($id)
    {
        $contact = Contact::findOrFail($id);
        
        // Marcar como lida automaticamente ao visualizar
        if (!$contact->read) {
            $contact->markAsRead();
        }
        
        return view('admin.contacts.show', compact('contact'));
    }

    public function markAsRead($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->markAsRead();
        
        return redirect()->back()->with('success', 'Mensagem marcada como lida');
    }

    public function markAsUnread($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->markAsUnread();
        
        return redirect()->back()->with('success', 'Mensagem marcada como não lida');
    }

    public function updateNotes(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);
        
        $request->validate([
            'notes' => 'nullable|string|max:5000',
        ]);
        
        $contact->update([
            'notes' => $request->notes,
        ]);
        
        return redirect()->back()->with('success', 'Nota salva com sucesso');
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();
        
        return redirect()->route('admin.contacts.index')->with('success', 'Mensagem excluída com sucesso');
    }
}

