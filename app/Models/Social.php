<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Social extends Model
{
    //

    public function scopeActive($query)
    {
        return $query->where('status', '1');
    }
}
