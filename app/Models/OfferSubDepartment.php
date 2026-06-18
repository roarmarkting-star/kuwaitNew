<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class OfferSubDepartment extends Model
{
    use HasFactory, SoftDeletes;

    protected $appends = ['slug'];

    public function getSlugAttribute($value){
        return Str::slug($this->name_ar);
    }

    public function offers()
    {
        return $this->hasMany(Offer::class, 'offer_sub_department_id', 'id');
    }

    public function capitalGovernorates()
    {
        return $this->belongsTo(CapitalGovernorate::class, 'capital_governorate_id');
    }
    
    //scopes
    public function scopeActive($query)
    {
        return $query->where('status', '1');
    }
}
