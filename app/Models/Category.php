<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['spendings_id', 'name'];

    public function spendings(): HasMany

    {

        return $this->hasMany(Spendings::class);

    }
}
