@extends('layouts.app')

@section('title', 'Modifier le produit')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Modifier : {{ $product->name }}</h1>

    <div class="bg-white rounded-xl shadow p-6">
        @if($errors->any())
            <div class="bg-red-50 text-red-600 text-sm p-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('products.update', $product) }}"
              enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')

            {{-- Nom --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>

            {{-- Catégorie --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie *</label>
                <select name="category_id"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <option value="">-- Choisir une catégorie --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">{{ old('description', $product->description) }}</textarea>
            </div>

            {{-- Prix + Stock --}}
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prix (FCFA) *</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock *</label>
                    <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Seuil alerte *</label>
                    <input type="number" name="stock_alert" value="{{ old('stock_alert', $product->stock_alert) }}" min="0"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
            </div>

            {{-- Image actuelle --}}
            @if($product->image)
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Image actuelle</label>
                <img src="{{ asset('storage/' . $product->image) }}"
                     class="w-24 h-24 rounded-lg object-cover border">
            </div>
            @endif

            {{-- Nouvelle image --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    {{ $product->image ? 'Changer l\'image' : 'Image' }}
                </label>
                <input type="file" name="image" accept="image/*"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <p class="text-xs text-gray-400 mt-1">Max 2 Mo. Laisser vide pour garder l'image actuelle.</p>
            </div>

            {{-- Actif --}}
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                    {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                    class="rounded text-indigo-600">
                <label for="is_active" class="text-sm text-gray-700">Produit actif</label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700">
                    Mettre à jour
                </button>
                <a href="{{ route('products.index') }}"
                    class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-200">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection