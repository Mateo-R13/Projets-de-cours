<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    public function ligneCommande(): HasMany {
        return $this->hasMany(ligneCommande::class);
    }
}
