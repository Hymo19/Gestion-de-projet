@extends('layouts.app')

@section('title', 'Clients')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Clients</h1>
    <a href="{{ route('clients.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
        + Nouveau client
    </a>
</div>

{{-- Recherche --}}
<div class="bg-white rounded-xl shadow p-4 mb-6">
    <form method="GET" action="{{ route('clients.index') }}" class="flex gap-4 items-end">
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Rechercher</label>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Nom, email ou téléphone..."
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
        </div>
        <button type="submit"
            class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700">
            Rechercher
        </button>
        <a href="{{ route('clients.index') }}"
            class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-200">
            Réinitialiser
        </a>
    </form>
</div>

{{-- Tableau --}}
<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">Nom</th>
                <th class="px-6 py-3 text-left">Email</th>
                <th class="px-6 py-3 text-left">Téléphone</th>
                <th class="px-6 py-3 text-left">Entreprise</th>
                <th class="px-6 py-3 text-center">Factures</th>
                <th class="px-6 py-3 text-center">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($clients as $client)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800">{{ $client->name }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $client->email ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $client->phone ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $client->company ?? '—' }}</td>
                <td class="px-6 py-4 text-center">
                    <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full text-xs font-medium">
                        {{ $client->invoices_count }}
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-3">
                        <a href="{{ route('clients.show', $client) }}"
                           class="text-green-600 hover:underline text-xs">Voir</a>
                        <a href="{{ route('clients.edit', $client) }}"
                           class="text-indigo-600 hover:underline text-xs">Modifier</a>
                        <form method="POST" action="{{ route('clients.destroy', $client) }}"
                              onsubmit="return confirm('Supprimer ce client ?')">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:underline text-xs">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                    Aucun client trouvé.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($clients->hasPages())
        <div class="px-6 py-4 border-t">
            {{ $clients->links() }}
        </div>
    @endif
</div>
@endsection