<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    public function Commande(): HasMany {
        return $this->hasMany(Commande::class);
    }
}
