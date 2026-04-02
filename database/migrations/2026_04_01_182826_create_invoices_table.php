<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('invoice_number')->unique();       // FAC-2025-0001

            // Montants
            $table->decimal('total_ht', 10, 2)->default(0);  // somme des lignes

            // Remise (optionnelle)
            $table->enum('discount_type', ['percent', 'fixed'])->nullable();
            $table->decimal('discount_value', 10, 2)->default(0);  // ex: 5 ou 4500
            $table->decimal('discount_amount', 10, 2)->default(0); // montant déduit calculé

            // TVA
            $table->decimal('tva_rate', 5, 2)->default(18);   // taux ex: 18.00
            $table->decimal('tva_amount', 10, 2)->default(0); // montant TVA calculé

            // Total final
            $table->decimal('total_ttc', 10, 2)->default(0);  // ce que paie le client

            // Statut et dates
            $table->enum('status', ['brouillon', 'emise', 'payee', 'annulee'])->default('brouillon');
            $table->date('issued_at')->nullable();
            $table->date('due_at')->nullable();
            $table->text('notes')->nullable();                 // remarques optionnelles

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};