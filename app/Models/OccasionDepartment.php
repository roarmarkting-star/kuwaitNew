<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class OccasionDepartment extends Model
{
    use HasFactory, SoftDeletes;

    protected $appends = ['slug'];

    public function getSlugAttribute($value){
        return Str::slug($this->name_ar);
    }

    //scopes
    public function scopeActive($query)
    {
        return $query->where('status', '1');
    }
}

