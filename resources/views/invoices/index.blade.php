@extends('layouts.app')

@section('title', 'Factures')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Factures</h1>
</div>

{{-- Filtres --}}
<div class="bg-white rounded-xl shadow p-4 mb-6">
    <form method="GET" action="{{ route('invoices.index') }}" class="flex gap-4 items-end">
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Rechercher</label>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Numéro ou nom du client..."
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
        </div>
        <div class="w-48">
            <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
            <select name="status"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <option value="">Tous les statuts</option>
                <option value="brouillon" {{ request('status') == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                <option value="emise"     {{ request('status') == 'emise'     ? 'selected' : '' }}>Émise</option>
                <option value="payee"     {{ request('status') == 'payee'     ? 'selected' : '' }}>Payée</option>
                <option value="annulee"   {{ request('status') == 'annulee'   ? 'selected' : '' }}>Annulée</option>
            </select>
        </div>
        <button type="submit"
            class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700">
            Filtrer
        </button>
        <a href="{{ route('invoices.index') }}"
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
                <th class="px-6 py-3 text-left">Numéro</th>
                <th class="px-6 py-3 text-left">Client</th>
                <th class="px-6 py-3 text-left">Vendeur</th>
                <th class="px-6 py-3 text-left">Date</th>
                <th class="px-6 py-3 text-right">Total TTC</th>
                <th class="px-6 py-3 text-center">Statut</th>
                <th class="px-6 py-3 text-center">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($invoices as $invoice)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800">
                    {{ $invoice->invoice_number }}
                </td>
                <td class="px-6 py-4 text-gray-700">
                    {{ $invoice->client->name }}
                </td>
                <td class="px-6 py-4 text-gray-500">
                    {{ $invoice->user->name }}
                </td>
                <td class="px-6 py-4 text-gray-500">
                    {{ $invoice->issued_at ? $invoice->issued_at->format('d/m/Y') : '—' }}
                </td>
                <td class="px-6 py-4 text-right font-bold text-gray-800">
                    {{ number_format($invoice->total_ttc, 0, ',', ' ') }} FCFA
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="bg-{{ $invoice->statusColor() }}-100 text-{{ $invoice->statusColor() }}-700 px-2 py-1 rounded-full text-xs font-medium">
                        {{ $invoice->statusLabel() }}
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-3">
                        <a href="{{ route('invoices.show', $invoice) }}"
                           class="text-green-600 hover:underline text-xs">Voir</a>
                        <a href="{{ route('invoices.pdf', $invoice) }}"
                           class="text-indigo-600 hover:underline text-xs">PDF</a>
                        @if($invoice->status === 'brouillon')
                            <form method="POST" action="{{ route('invoices.destroy', $invoice) }}"
                                  onsubmit="return confirm('Supprimer cette facture ?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:underline text-xs">Supprimer</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                    Aucune facture trouvée.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($invoices->hasPages())
        <div class="px-6 py-4 border-t">
            {{ $invoices->links() }}
        </div>
    @endif
</div>
@endsection