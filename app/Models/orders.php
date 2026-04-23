<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use illuminate\Database\Eloquent\Relations\BelongsTo;

class orders extends Model
{
    public function customers(): BelongsTo{
        return $this->belongsTo(customers::class);
    }

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
    ];
}
