<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'stock_quantity',
        'stock_alert',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price'     => 'decimal:2',
    ];

    // Relation : un produit appartient à une catégorie
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relation : un produit peut être dans plusieurs lignes de facture
    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    // Relation : un produit peut être dans plusieurs paniers
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    // Helper : stock critique ?
    public function isStockCritique(): bool
    {
        return $this->stock_quantity <= $this->stock_alert;
    }
}