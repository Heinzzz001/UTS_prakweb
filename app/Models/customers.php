<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use illuminate\Database\Eloquent\Relations\HasMany;

class customers extends Model
{
    public function orders(): Hasmany{
        return $this->hasMany(orders::class);
    }

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
    ];
}
