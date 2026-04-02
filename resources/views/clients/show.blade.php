@extends('layouts.app')

@section('title', 'Fiche client')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">{{ $client->name }}</h1>
    <div class="flex gap-3">
        <a href="{{ route('clients.edit', $client) }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            Modifier
        </a>
        <a href="{{ route('clients.index') }}"
           class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200">
            Retour
        </a>
    </div>
</div>

<div class="grid grid-cols-3 gap-6">

    {{-- Infos client --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold text-gray-700 mb-4">Informations</h2>
        <div class="space-y-3 text-sm">
            <div>
                <span class="text-gray-400">Email</span>
                <p class="text-gray-800 font-medium">{{ $client->email ?? '—' }}</p>
            </div>
            <div>
                <span class="text-gray-400">Téléphone</span>
                <p class="text-gray-800 font-medium">{{ $client->phone ?? '—' }}</p>
            </div>
            <div>
                <span class="text-gray-400">Entreprise</span>
                <p class="text-gray-800 font-medium">{{ $client->company ?? '—' }}</p>
            </div>
            <div>
                <span class="text-gray-400">Adresse</span>
                <p class="text-gray-800 font-medium">{{ $client->address ?? '—' }}</p>
            </div>
            <div>
                <span class="text-gray-400">Client depuis</span>
                <p class="text-gray-800 font-medium">{{ $client->created_at->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>

    {{-- Historique factures --}}
    <div class="col-span-2 bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold text-gray-700 mb-4">Historique des factures</h2>

        @if($invoices->isEmpty())
            <p class="text-gray-400 text-sm">Aucune facture pour ce client.</p>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-2 text-left">Numéro</th>
                        <th class="px-4 py-2 text-left">Date</th>
                        <th class="px-4 py-2 text-right">Total TTC</th>
                        <th class="px-4 py-2 text-center">Statut</th>
                        <th class="px-4 py-2 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($invoices as $invoice)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $invoice->invoice_number }}</td>
                        <td class="px-4 py-3 text-gray-500">
                            {{ $invoice->issued_at ? $invoice->issued_at->format('d/m/Y') : '—' }}
                        </td>
                        <td class="px-4 py-3 text-right font-medium">
                            {{ number_format($invoice->total_ttc, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="bg-{{ $invoice->statusColor() }}-100 text-{{ $invoice->statusColor() }}-700 px-2 py-1 rounded-full text-xs">
                                {{ $invoice->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('invoices.show', $invoice) }}"
                               class="text-indigo-600 hover:underline text-xs">Voir</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection