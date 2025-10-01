<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commande extends Model
{
    public function ligneCommande(): HasMany {
        return $this->hasMany(ligneCommande::class);
    }

    public function Client(): BelongsTo {
        return $this->belongsTo(Client::class);
    }
}
