<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'product_id',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'subtotal'   => 'decimal:2',
    ];

    // Une ligne appartient à une facture
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    // Une ligne appartient à un produit
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}