<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Afficher le panier
    public function index()
    {
        $cartItems = CartItem::with('product')
                        ->where('user_id', Auth::id())
                        ->get();

        // Calcul du total
        $total = $cartItems->sum(fn($item) => $item->quantity * $item->product->price);

        return view('cart.index', compact('cartItems', 'total'));
    }

    // Ajouter un produit au panier
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($request->product_id);

        // Vérifier stock disponible
        if ($product->stock_quantity < $request->quantity) {
            return back()->with('error', 'Stock insuffisant. Disponible : ' . $product->stock_quantity);
        }

        // Si le produit est déjà dans le panier → on additionne la quantité
        $cartItem = CartItem::where('user_id', Auth::id())
                            ->where('product_id', $request->product_id)
                            ->first();

        if ($cartItem) {
            $newQty = $cartItem->quantity + $request->quantity;

            // Vérifier que la nouvelle quantité ne dépasse pas le stock
            if ($newQty > $product->stock_quantity) {
                return back()->with('error', 'Stock insuffisant pour cette quantité.');
            }

            $cartItem->update(['quantity' => $newQty]);
        } else {
            CartItem::create([
                'user_id'    => Auth::id(),
                'product_id' => $request->product_id,
                'quantity'   => $request->quantity,
            ]);
        }

        return back()->with('success', 'Produit ajouté au panier.');
    }

    // Modifier la quantité d'un item
    public function update(Request $request, CartItem $cartItem)
    {
        // Vérifier que l'item appartient bien à l'utilisateur connecté
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        // Vérifier le stock
        if ($request->quantity > $cartItem->product->stock_quantity) {
            return back()->with('error', 'Stock insuffisant. Disponible : ' . $cartItem->product->stock_quantity);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Quantité mise à jour.');
    }

    // Supprimer un item du panier
    public function remove(CartItem $cartItem)
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();
        return back()->with('success', 'Produit retiré du panier.');
    }

    // Vider tout le panier
    public function clear()
    {
        CartItem::where('user_id', Auth::id())->delete();
        return back()->with('success', 'Panier vidé.');
    }
}