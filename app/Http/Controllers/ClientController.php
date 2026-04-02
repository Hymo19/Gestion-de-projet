<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::withCount('invoices');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
        }

        $clients = $query->latest()->paginate(10);
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['nullable', 'email', 'unique:clients'],
            'phone'   => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'company' => ['nullable', 'string', 'max:255'],
        ]);

        Client::create($request->only('name', 'email', 'phone', 'address', 'company'));

        return redirect()->route('clients.index')
                         ->with('success', 'Client créé avec succès.');
    }

    public function show(Client $client)
    {
        // Historique des factures du client
        $invoices = $client->invoices()->latest()->get();
        return view('clients.show', compact('client', 'invoices'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['nullable', 'email', 'unique:clients,email,' . $client->id],
            'phone'   => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'company' => ['nullable', 'string', 'max:255'],
        ]);

        $client->update($request->only('name', 'email', 'phone', 'address', 'company'));

        return redirect()->route('clients.index')
                         ->with('success', 'Client mis à jour.');
    }

    public function destroy(Client $client)
    {
        // Empêcher suppression si des factures existent
        if ($client->invoices()->count() > 0) {
            return back()->with('error', 'Impossible : ce client a des factures associées.');
        }

        $client->delete();
        return redirect()->route('clients.index')
                         ->with('success', 'Client supprimé.');
    }
}