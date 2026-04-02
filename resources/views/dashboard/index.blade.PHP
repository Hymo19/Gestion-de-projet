@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Tableau de bord</h1>
    <p class="text-gray-500 text-sm mt-1">Bienvenue, {{ Auth::user()->name }} 👋</p>
</div>

{{-- Cartes statistiques --}}
<div class="grid grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-gray-400">Total Produits</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalProduits }}</p>
            </div>
            <span class="text-3xl">📦</span>
        </div>
        <a href="{{ route('products.index') }}" class="text-xs text-indigo-600 hover:underline mt-3 block">
            Voir les produits →
        </a>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-gray-400">Total Clients</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalClients }}</p>
            </div>
            <span class="text-3xl">👥</span>
        </div>
        <a href="{{ route('clients.index') }}" class="text-xs text-indigo-600 hover:underline mt-3 block">
            Voir les clients →
        </a>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-gray-400">Factures impayées</p>
                <p class="text-3xl font-bold text-orange-500 mt-1">{{ $facturesImpayees }}</p>
            </div>
            <span class="text-3xl">🧾</span>
        </div>
        <a href="{{ route('invoices.index', ['status' => 'emise']) }}"
           class="text-xs text-indigo-600 hover:underline mt-3 block">
            Voir les factures →
        </a>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-gray-400">CA ce mois</p>
                <p class="text-2xl font-bold text-green-600 mt-1">
                    {{ number_format($caMois, 0, ',', ' ') }}
                </p>
                <p class="text-xs text-gray-400">FCFA</p>
            </div>
            <span class="text-3xl">💰</span>
        </div>
        <p class="text-xs text-gray-400 mt-3">
            Total : {{ number_format($caTotal, 0, ',', ' ') }} FCFA
        </p>
    </div>

</div>

<div class="grid grid-cols-2 gap-6">

    {{-- Produits en stock critique --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
            ⚠️ Stock critique
            <span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full">
                {{ $stockCritique->count() }}
            </span>
        </h2>

        @if($stockCritique->isEmpty())
            <p class="text-gray-400 text-sm">Aucun produit en stock critique. ✅</p>
        @else
            <div class="space-y-3">
                @foreach($stockCritique as $produit)
                <div class="flex justify-between items-center text-sm">
                    <div>
                        <p class="font-medium text-gray-800">{{ $produit->name }}</p>
                        <p class="text-xs text-gray-400">{{ $produit->category->name }}</p>
                    </div>
                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-bold">
                        {{ $produit->stock_quantity }} restants
                    </span>
                </div>
                @endforeach
            </div>
            <a href="{{ route('products.index') }}"
               class="block text-xs text-indigo-600 hover:underline mt-4">
                Gérer le stock →
            </a>
        @endif
    </div>

    {{-- Dernières factures --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold text-gray-700 mb-4">🧾 Dernières factures</h2>

        @if($dernieresFactures->isEmpty())
            <p class="text-gray-400 text-sm">Aucune facture pour le moment.</p>
        @else
            <div class="space-y-3">
                @foreach($dernieresFactures as $facture)
                <div class="flex justify-between items-center text-sm">
                    <div>
                        <p class="font-medium text-gray-800">{{ $facture->invoice_number }}</p>
                        <p class="text-xs text-gray-400">{{ $facture->client->name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-medium text-gray-800">
                            {{ number_format($facture->total_ttc, 0, ',', ' ') }} FCFA
                        </p>
                        <span class="bg-{{ $facture->statusColor() }}-100 text-{{ $facture->statusColor() }}-700 text-xs px-2 py-0.5 rounded-full">
                            {{ $facture->statusLabel() }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            <a href="{{ route('invoices.index') }}"
               class="block text-xs text-indigo-600 hover:underline mt-4">
                Voir toutes les factures →
            </a>
        @endif
    </div>

</div>
@endsection