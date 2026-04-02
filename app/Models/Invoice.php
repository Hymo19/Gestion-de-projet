<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'client_id',
        'user_id',
        'invoice_number',
        'total_ht',
        'discount_type',
        'discount_value',
        'discount_amount',
        'tva_rate',
        'tva_amount',
        'total_ttc',
        'status',
        'issued_at',
        'due_at',
        'notes',
    ];

    protected $casts = [
        'issued_at'       => 'date',
        'due_at'          => 'date',
        'total_ht'        => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tva_amount'      => 'decimal:2',
        'total_ttc'       => 'decimal:2',
    ];

    // Une facture appartient à un client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Une facture appartient à un utilisateur (vendeur)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Une facture a plusieurs lignes
    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    // Générer le numéro de facture automatiquement
    // ex: FAC-2025-0001
    public static function generateNumber(): string
    {
        $year  = date('Y');
        $last  = self::whereYear('created_at', $year)->count();
        $count = str_pad($last + 1, 4, '0', STR_PAD_LEFT);
        return "FAC-{$year}-{$count}";
    }

    // Helper : libellé du statut en français
    public function statusLabel(): string
    {
        return match($this->status) {
            'brouillon' => 'Brouillon',
            'emise'     => 'Émise',
            'payee'     => 'Payée',
            'annulee'   => 'Annulée',
            default     => $this->status,
        };
    }

    // Helper : couleur badge selon statut (pour Tailwind)
    public function statusColor(): string
    {
        return match($this->status) {
            'brouillon' => 'gray',
            'emise'     => 'blue',
            'payee'     => 'green',
            'annulee'   => 'red',
            default     => 'gray',
        };
    }
}