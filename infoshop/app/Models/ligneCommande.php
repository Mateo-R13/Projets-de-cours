<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ligneCommande extends Model
{
    public function Produit(): BelongsTo {
        return $this->belongsTo(Produit::class);
    }

    public function Commande(): BelongsTo {
        return $this->belongsTo(Commande::class);
    }
}
