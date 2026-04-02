@extends('layouts.app')

@section('title', 'Valider le panier')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Valider le panier</h1>
    <a href="{{ route('cart.index') }}"
       class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200">
        ← Retour au panier
    </a>
</div>

<div class="grid grid-cols-3 gap-6">

    {{-- Formulaire --}}
    <div class="col-span-2">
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

            <form method="POST" action="{{ route('invoices.store-from-cart') }}" id="invoiceForm">
                @csrf

                {{-- Client --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Client *</label>
                    <select name="client_id" required
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        <option value="">-- Choisir un client --</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                {{ $client->name }} {{ $client->company ? '(' . $client->company . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Dates --}}
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date d'émission *</label>
                        <input type="date" name="issued_at" value="{{ old('issued_at', date('Y-m-d')) }}" required
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date d'échéance</label>
                        <input type="date" name="due_at" value="{{ old('due_at') }}"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                </div>

                {{-- TVA --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Taux TVA (%) *</label>
                    <input type="number" name="tva_rate" value="{{ old('tva_rate', 18) }}"
                           step="0.01" min="0" max="100" id="tvaRate"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>

                {{-- Remise --}}
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type de remise</label>
                        <select name="discount_type" id="discountType"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            <option value="">Aucune remise</option>
                            <option value="percent" {{ old('discount_type') == 'percent' ? 'selected' : '' }}>
                                Pourcentage (%)
                            </option>
                            <option value="fixed" {{ old('discount_type') == 'fixed' ? 'selected' : '' }}>
                                Montant fixe (FCFA)
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Valeur remise</label>
                        <input type="number" name="discount_value" value="{{ old('discount_value', 0) }}"
                               step="0.01" min="0" id="discountValue"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                </div>

                {{-- Notes --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea name="notes" rows="2"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                        placeholder="Remarques optionnelles...">{{ old('notes') }}</textarea>
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 font-medium">
                    Confirmer et créer la facture
                </button>
            </form>
        </div>
    </div>

    {{-- Résumé panier --}}
    <div class="space-y-4">

        {{-- Lignes --}}
        <div class="bg-white rounded-xl shadow p-4">
            <h2 class="font-semibold text-gray-700 mb-3">Récapitulatif</h2>
            <div class="space-y-3">
                @php $totalHt = 0; @endphp
                @foreach($cartItems as $item)
                    @php
                        $subtotal = $item->quantity * $item->product->price;
                        $totalHt += $subtotal;
                    @endphp
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">
                            {{ $item->product->name }}
                            <span class="text-gray-400">× {{ $item->quantity }}</span>
                        </span>
                        <span class="font-medium">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Calcul dynamique --}}
        <div class="bg-white rounded-xl shadow p-4" id="summary">
            <h2 class="font-semibold text-gray-700 mb-3">Calcul</h2>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between text-gray-500">
                    <span>Total HT</span>
                    <span id="summaryHt">{{ number_format($totalHt, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="flex justify-between text-gray-500">
                    <span>Remise</span>
                    <span id="summaryDiscount">0 FCFA</span>
                </div>
                <div class="flex justify-between text-gray-500">
                    <span>TVA (<span id="summaryTvaRate">18</span>%)</span>
                    <span id="summaryTva">0 FCFA</span>
                </div>
                <div class="border-t pt-2 flex justify-between font-bold text-gray-800">
                    <span>Total TTC</span>
                    <span id="summaryTtc">0 FCFA</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Calcul dynamique en JavaScript --}}
<script>
    const totalHt = {{ $totalHt }};

    function recalculate() {
        const tvaRate      = parseFloat(document.getElementById('tvaRate').value) || 0;
        const discountType = document.getElementById('discountType').value;
        const discountVal  = parseFloat(document.getElementById('discountValue').value) || 0;

        // Remise
        let discountAmount = 0;
        if (discountType === 'percent') {
            discountAmount = totalHt * (discountVal / 100);
        } else if (discountType === 'fixed') {
            discountAmount = discountVal;
        }

        const apresRemise = totalHt - discountAmount;
        const tvaAmount   = apresRemise * (tvaRate / 100);
        const totalTtc    = apresRemise + tvaAmount;

        // Mettre à jour l'affichage
        document.getElementById('summaryDiscount').textContent =
            '-' + Math.round(discountAmount).toLocaleString('fr-FR') + ' FCFA';
        document.getElementById('summaryTvaRate').textContent  = tvaRate;
        document.getElementById('summaryTva').textContent      =
            Math.round(tvaAmount).toLocaleString('fr-FR') + ' FCFA';
        document.getElementById('summaryTtc').textContent      =
            Math.round(totalTtc).toLocaleString('fr-FR') + ' FCFA';
    }

    document.getElementById('tvaRate').addEventListener('input', recalculate);
    document.getElementById('discountType').addEventListener('change', recalculate);
    document.getElementById('discountValue').addEventListener('input', recalculate);

    // Calcul initial
    recalculate();
</script>
@endsection