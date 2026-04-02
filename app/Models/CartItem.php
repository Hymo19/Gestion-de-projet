<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];

    // Un item panier appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un item panier appartient à un produit
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Sous-total de cette ligne panier
    public function subtotal(): float
    {
        return $this->quantity * $this->product->price;
    }
}
