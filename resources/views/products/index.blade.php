@extends('layouts.app')

@section('title', 'Produits')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Produits</h1>
    <a href="{{ route('products.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
        + Nouveau produit
    </a>
</div>

{{-- Filtres --}}
<div class="bg-white rounded-xl shadow p-4 mb-6">
    <form method="GET" action="{{ route('products.index') }}" class="flex gap-4 items-end">
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Rechercher</label>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Nom du produit..."
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
        </div>
        <div class="w-56">
            <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
            <select name="category_id"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <option value="">Toutes les catégories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit"
            class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700">
            Filtrer
        </button>
        <a href="{{ route('products.index') }}"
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
                <th class="px-6 py-3 text-left">Produit</th>
                <th class="px-6 py-3 text-left">Catégorie</th>
                <th class="px-6 py-3 text-right">Prix</th>
                <th class="px-6 py-3 text-center">Stock</th>
                <th class="px-6 py-3 text-center">Statut</th>
                <th class="px-6 py-3 text-center">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($products as $product)
            <tr class="hover:bg-gray-50">

                {{-- Produit + image --}}
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 class="w-10 h-10 rounded-lg object-cover">
                        @else
                            <div class="w-10 h-10 rounded-lg bg-gray-200 flex items-center justify-center text-gray-400">
                                📦
                            </div>
                        @endif
                        <span class="font-medium text-gray-800">{{ $product->name }}</span>
                    </div>
                </td>

                {{-- Catégorie --}}
                <td class="px-6 py-4 text-gray-500">
                    {{ $product->category->name }}
                </td>

                {{-- Prix --}}
                <td class="px-6 py-4 text-right font-medium text-gray-800">
                    {{ number_format($product->price, 0, ',', ' ') }} FCFA
                </td>

                {{-- Stock --}}
                <td class="px-6 py-4 text-center">
                    @if($product->isStockCritique())
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-medium">
                            ⚠️ {{ $product->stock_quantity }}
                        </span>
                    @else
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">
                            {{ $product->stock_quantity }}
                        </span>
                    @endif
                </td>

                {{-- Statut --}}
                <td class="px-6 py-4 text-center">
                    @if($product->is_active)
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Actif</span>
                    @else
                        <span class="bg-gray-100 text-gray-500 px-2 py-1 rounded-full text-xs">Inactif</span>
                    @endif
                </td>

                {{-- Actions --}}
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-3 items-center">

                        {{-- Ajouter au panier --}}
                        <form method="POST" action="{{ route('cart.add') }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit"
                                    class="bg-indigo-600 text-white px-3 py-1 rounded-lg hover:bg-indigo-700 text-xs">
                                🛒 Ajouter
                            </button>
                        </form>

                        <a href="{{ route('products.edit', $product) }}"
                           class="text-indigo-600 hover:underline text-xs">Modifier</a>

                        <form method="POST" action="{{ route('products.destroy', $product) }}"
                              onsubmit="return confirm('Supprimer ce produit ?')">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:underline text-xs">Supprimer</button>
                        </form>

                    </div>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                    Aucun produit trouvé.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($products->hasPages())
        <div class="px-6 py-4 border-t">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection