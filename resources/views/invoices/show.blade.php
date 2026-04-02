@extends('layouts.app')

@section('title', 'Facture ' . $invoice->invoice_number)

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">{{ $invoice->invoice_number }}</h1>
    <div class="flex gap-3">
        <a href="{{ route('invoices.pdf', $invoice) }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 text-sm">
            📄 Télécharger PDF
        </a>
        <a href="{{ route('invoices.index') }}"
           class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 text-sm">
            ← Retour
        </a>
    </div>
</div>

<div class="grid grid-cols-3 gap-6 mb-6">

    {{-- Infos facture --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold text-gray-700 mb-4">Informations</h2>
        <div class="space-y-3 text-sm">
            <div>
                <span class="text-gray-400">Numéro</span>
                <p class="font-medium text-gray-800">{{ $invoice->invoice_number }}</p>
            </div>
            <div>
                <span class="text-gray-400">Date d'émission</span>
                <p class="font-medium text-gray-800">
                    {{ $invoice->issued_at ? $invoice->issued_at->format('d/m/Y') : '—' }}
                </p>
            </div>
            <div>
                <span class="text-gray-400">Date d'échéance</span>
                <p class="font-medium text-gray-800">
                    {{ $invoice->due_at ? $invoice->due_at->format('d/m/Y') : '—' }}
                </p>
            </div>
            <div>
                <span class="text-gray-400">Vendeur</span>
                <p class="font-medium text-gray-800">{{ $invoice->user->name }}</p>
            </div>
        </div>
    </div>

    {{-- Infos client --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold text-gray-700 mb-4">Client</h2>
        <div class="space-y-3 text-sm">
            <div>
                <span class="text-gray-400">Nom</span>
                <p class="font-medium text-gray-800">{{ $invoice->client->name }}</p>
            </div>
            <div>
                <span class="text-gray-400">Email</span>
                <p class="font-medium text-gray-800">{{ $invoice->client->email ?? '—' }}</p>
            </div>
            <div>
                <span class="text-gray-400">Téléphone</span>
                <p class="font-medium text-gray-800">{{ $invoice->client->phone ?? '—' }}</p>
            </div>
            <div>
                <span class="text-gray-400">Entreprise</span>
                <p class="font-medium text-gray-800">{{ $invoice->client->company ?? '—' }}</p>
            </div>
        </div>
    </div>

    {{-- Statut --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold text-gray-700 mb-4">Statut</h2>
        <span class="bg-{{ $invoice->statusColor() }}-100 text-{{ $invoice->statusColor() }}-700 px-3 py-1 rounded-full text-sm font-medium">
            {{ $invoice->statusLabel() }}
        </span>

        {{-- Changer le statut --}}
        <div class="mt-4">
            <form method="POST" action="{{ route('invoices.update-status', $invoice) }}">
                @csrf @method('PATCH')
                <label class="block text-sm font-medium text-gray-700 mb-1">Changer le statut</label>
                <select name="status"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 mb-2">
                    <option value="brouillon" {{ $invoice->status == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                    <option value="emise"     {{ $invoice->status == 'emise'     ? 'selected' : '' }}>Émise</option>
                    <option value="payee"     {{ $invoice->status == 'payee'     ? 'selected' : '' }}>Payée</option>
                    <option value="annulee"   {{ $invoice->status == 'annulee'   ? 'selected' : '' }}>Annulée</option>
                </select>
                <button type="submit"
                    class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 text-sm">
                    Mettre à jour
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Lignes de facture --}}
<div class="bg-white rounded-xl shadow overflow-hidden mb-6">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">Produit</th>
                <th class="px-6 py-3 text-center">Quantité</th>
                <th class="px-6 py-3 text-right">Prix unitaire</th>
                <th class="px-6 py-3 text-right">Sous-total</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($invoice->items as $item)
            <tr>
                <td class="px-6 py-4 font-medium text-gray-800">{{ $item->product->name }}</td>
                <td class="px-6 py-4 text-center text-gray-600">{{ $item->quantity }}</td>
                <td class="px-6 py-4 text-right text-gray-600">
                    {{ number_format($item->unit_price, 0, ',', ' ') }} FCFA
                </td>
                <td class="px-6 py-4 text-right font-medium text-gray-800">
                    {{ number_format($item->subtotal, 0, ',', ' ') }} FCFA
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Totaux --}}
<div class="flex justify-end">
    <div class="bg-white rounded-xl shadow p-6 w-80">
        <div class="space-y-2 text-sm">
            <div class="flex justify-between text-gray-500">
                <span>Total HT</span>
                <span>{{ number_format($invoice->total_ht, 0, ',', ' ') }} FCFA</span>
            </div>
            @if($invoice->discount_amount > 0)
            <div class="flex justify-between text-red-500">
                <span>
                    Remise
                    @if($invoice->discount_type === 'percent')
                        ({{ $invoice->discount_value }}%)
                    @endif
                </span>
                <span>- {{ number_format($invoice->discount_amount, 0, ',', ' ') }} FCFA</span>
            </div>
            @endif
            <div class="flex justify-between text-gray-500">
                <span>TVA ({{ $invoice->tva_rate }}%)</span>
                <span>{{ number_format($invoice->tva_amount, 0, ',', ' ') }} FCFA</span>
            </div>
            <div class="border-t pt-2 flex justify-between font-bold text-gray-800 text-base">
                <span>Total TTC</span>
                <span>{{ number_format($invoice->total_ttc, 0, ',', ' ') }} FCFA</span>
            </div>
        </div>
    </div>
</div>

@if($invoice->notes)
<div class="mt-6 bg-white rounded-xl shadow p-4">
    <h3 class="text-sm font-medium text-gray-700 mb-1">Notes</h3>
    <p class="text-sm text-gray-500">{{ $invoice->notes }}</p>
</div>
@endif
@endsection