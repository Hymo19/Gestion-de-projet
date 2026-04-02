<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    // Relation : une catégorie a plusieurs produits
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Générer le slug automatiquement depuis le nom
    public static function generateSlug(string $name): string
    {
        return Str::slug($name);
    }
}