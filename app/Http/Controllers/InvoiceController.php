<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\CartItem;
use App\Models\Client;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    // Liste des factures
    public function index(Request $request)
    {
        $query = Invoice::with('client', 'user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('invoice_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('client', fn($q) =>
                      $q->where('name', 'like', '%' . $request->search . '%')
                  );
        }

        $invoices = $query->latest()->paginate(10);
        return view('invoices.index', compact('invoices'));
    }

    // Formulaire de création manuelle
    public function create()
    {
        $clients  = Client::all();
        $products = Product::where('is_active', true)->get();
        return view('invoices.create', compact('clients', 'products'));
    }

    // Créer une facture depuis le panier
    public function createFromCart()
    {
        $cartItems = CartItem::with('product')
                        ->where('user_id', Auth::id())
                        ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                             ->with('error', 'Votre panier est vide.');
        }

        $clients = Client::all();
        return view('invoices.create-from-cart', compact('cartItems', 'clients'));
    }

    // Enregistrer la facture (depuis le panier)
    public function storeFromCart(Request $request)
    {
        $request->validate([
            'client_id'      => ['required', 'exists:clients,id'],
            'tva_rate'       => ['required', 'numeric', 'min:0'],
            'discount_type'  => ['nullable', 'in:percent,fixed'],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
            'issued_at'      => ['required', 'date'],
            'due_at'         => ['nullable', 'date', 'after_or_equal:issued_at'],
            'notes'          => ['nullable', 'string'],
        ]);

        $cartItems = CartItem::with('product')
                        ->where('user_id', Auth::id())
                        ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Panier vide.');
        }

        // Tout dans une transaction pour éviter les erreurs partielles
        DB::transaction(function () use ($request, $cartItems) {

            // 1. Calculer total_ht
            $total_ht = $cartItems->sum(fn($item) => $item->quantity * $item->product->price);

            // 2. Calculer la remise
            $discount_type   = $request->discount_type;
            $discount_value  = $request->discount_value ?? 0;
            $discount_amount = 0;

            if ($discount_type === 'percent') {
                $discount_amount = $total_ht * ($discount_value / 100);
            } elseif ($discount_type === 'fixed') {
                $discount_amount = $discount_value;
            }

            $apres_remise = $total_ht - $discount_amount;

            // 3. Calculer TVA
            $tva_rate   = $request->tva_rate;
            $tva_amount = $apres_remise * ($tva_rate / 100);

            // 4. Total TTC
            $total_ttc = $apres_remise + $tva_amount;

            // 5. Créer la facture
            $invoice = Invoice::create([
                'client_id'       => $request->client_id,
                'user_id'         => Auth::id(),
                'invoice_number'  => Invoice::generateNumber(),
                'total_ht'        => $total_ht,
                'discount_type'   => $discount_type,
                'discount_value'  => $discount_value,
                'discount_amount' => $discount_amount,
                'tva_rate'        => $tva_rate,
                'tva_amount'      => $tva_amount,
                'total_ttc'       => $total_ttc,
                'status'          => 'emise',
                'issued_at'       => $request->issued_at,
                'due_at'          => $request->due_at,
                'notes'           => $request->notes,
            ]);

            // 6. Créer les lignes de facture + décrémenter le stock
            foreach ($cartItems as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'unit_price' => $item->product->price,
                    'subtotal'   => $item->quantity * $item->product->price,
                ]);

                // Décrémenter le stock du produit
                $item->product->decrement('stock_quantity', $item->quantity);
            }

            // 7. Vider le panier
            CartItem::where('user_id', Auth::id())->delete();
        });

        return redirect()->route('invoices.index')
                         ->with('success', 'Facture créée avec succès.');
    }

    // Voir le détail d'une facture
    public function show(Invoice $invoice)
    {
        $invoice->load('client', 'user', 'items.product');
        return view('invoices.show', compact('invoice'));
    }

    // Changer le statut d'une facture
    public function updateStatus(Request $request, Invoice $invoice)
    {
        $request->validate([
            'status' => ['required', 'in:brouillon,emise,payee,annulee'],
        ]);

        $invoice->update(['status' => $request->status]);

        return back()->with('success', 'Statut mis à jour.');
    }

    // Télécharger la facture en PDF
    public function pdf(Invoice $invoice)
    {
        $invoice->load('client', 'user', 'items.product');
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));
        return $pdf->download('facture-' . $invoice->invoice_number . '.pdf');
    }

    // Supprimer (uniquement si brouillon)
    public function destroy(Invoice $invoice)
    {
        if ($invoice->status !== 'brouillon') {
            return back()->with('error', 'Seules les factures en brouillon peuvent être supprimées.');
        }

        $invoice->delete();
        return redirect()->route('invoices.index')
                         ->with('success', 'Facture supprimée.');
    }
}
