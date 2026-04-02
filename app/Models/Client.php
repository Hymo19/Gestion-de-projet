<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'company',
    ];

    // Un client a plusieurs factures
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    // Chiffre d'affaires total du client
    public function totalAchats(): float
    {
        return $this->invoices()->where('status', 'payee')->sum('total_ttc');
    }
}