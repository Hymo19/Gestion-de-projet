@extends('layouts.app')

@section('title', 'Panier')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">🛒 Mon Panier</h1>
    @if($cartItems->isNotEmpty())
        <form method="POST" action="{{ route('cart.clear') }}"
              onsubmit="return confirm('Vider tout le panier ?')">
            @csrf @method('DELETE')
            <button class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 text-sm">
                Vider le panier
            </button>
        </form>
    @endif
</div>

@if($cartItems->isEmpty())
    <div class="bg-white rounded-xl shadow p-12 text-center">
        <p class="text-5xl mb-4">🛒</p>
        <p class="text-gray-500 text-lg mb-4">Votre panier est vide.</p>
        <a href="{{ route('products.index') }}"
           class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
            Voir les produits
        </a>
    </div>
@else
    <div class="grid grid-cols-3 gap-6">

        {{-- Lignes du panier --}}
        <div class="col-span-2 space-y-4">
            @foreach($cartItems as $item)
            <div class="bg-white rounded-xl shadow p-4 flex items-center gap-4">

                {{-- Image produit --}}
                @if($item->product->image)
                    <img src="{{ asset('storage/' . $item->product->image) }}"
                         class="w-16 h-16 rounded-lg object-cover">
                @else
                    <div class="w-16 h-16 rounded-lg bg-gray-100 flex items-center justify-center text-2xl">
                        📦
                    </div>
                @endif

                {{-- Infos produit --}}
                <div class="flex-1">
                    <p class="font-semibold text-gray-800">{{ $item->product->name }}</p>
                    <p class="text-sm text-gray-400">{{ $item->product->category->name }}</p>
                    <p class="text-indigo-600 font-medium text-sm mt-1">
                        {{ number_format($item->product->price, 0, ',', ' ') }} FCFA / unité
                    </p>
                </div>

                {{-- Modifier la quantité --}}
                <form method="POST" action="{{ route('cart.update', $item) }}"
                      class="flex items-center gap-2">
                    @csrf @method('PATCH')
                    <input type="number" name="quantity" value="{{ $item->quantity }}"
                           min="1" max="{{ $item->product->stock_quantity }}"
                           class="w-16 border rounded-lg px-2 py-1 text-center focus:outline-none focus:ring-2 focus:ring-indigo-400 text-sm">
                    <button type="submit"
                            class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-lg hover:bg-indigo-200 text-sm">
                        Màj
                    </button>
                </form>

                {{-- Sous-total --}}
                <div class="text-right min-w-[100px]">
                    <p class="font-bold text-gray-800">
                        {{ number_format($item->quantity * $item->product->price, 0, ',', ' ') }} FCFA
                    </p>
                    <p class="text-xs text-gray-400">{{ $item->quantity }} × {{ number_format($item->product->price, 0, ',', ' ') }}</p>
                </div>

                {{-- Supprimer --}}
                <form method="POST" action="{{ route('cart.remove', $item) }}">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="text-red-400 hover:text-red-600 text-xl font-bold"
                            title="Retirer">
                        ×
                    </button>
                </form>
            </div>
            @endforeach
        </div>

        {{-- Résumé --}}
        <div class="bg-white rounded-xl shadow p-6 h-fit">
            <h2 class="font-semibold text-gray-700 mb-4 text-lg">Résumé</h2>

            <div class="space-y-3 text-sm mb-6">
                <div class="flex justify-between text-gray-500">
                    <span>Nombre d'articles</span>
                    <span>{{ $cartItems->sum('quantity') }}</span>
                </div>
                <div class="flex justify-between text-gray-500">
                    <span>Nombre de produits</span>
                    <span>{{ $cartItems->count() }}</span>
                </div>
                <div class="border-t pt-3 flex justify-between font-bold text-gray-800 text-base">
                    <span>Total HT</span>
                    <span>{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                </div>
            </div>

            {{-- Bouton valider --}}
            <a href="{{ route('invoices.create-from-cart') }}"
               class="block w-full text-center bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 font-medium">
                Valider et facturer →
            </a>

            <a href="{{ route('products.index') }}"
               class="block w-full text-center bg-gray-100 text-gray-700 py-2 rounded-lg hover:bg-gray-200 mt-3 text-sm">
                Continuer les achats
            </a>
        </div>
    </div>
@endif
@endsection