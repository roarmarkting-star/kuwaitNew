<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Diwan extends Model
{
    use HasFactory, SoftDeletes;

    protected $appends = ['slug', 'full_address'];

    public function getSlugAttribute($value){
        return Str::slug($this->name_ar);
    }

    public function getFullAddressAttribute($value){
        $capitalGovernorates = $this->capitalGovernorates?->name_ar;
        $areas = $this->areas?->name_ar;
        $sectors = $this->sectors?->name_ar;
        $address = $this->adress;
        $lane = $this->lane;
        $house = $this->house;
        return $full_address = $capitalGovernorates .' - '.$areas .' - '.$sectors .' - '.$address .' - '.$lane .' - '.$house;
    }

    public function capitalGovernorates()
    {
        return $this->belongsTo(CapitalGovernorate::class, 'capital_governorate_id');
    }

    public function cities()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function areas()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function sectors()
    {
        return $this->belongsTo(Sector::class, 'sector_id');
    }

    //scopes
    public function scopeActive($query)
    {
        return $query->where('status', '1');
    }
}



