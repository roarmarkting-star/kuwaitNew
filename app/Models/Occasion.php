<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Occasion extends Model
{
    use HasFactory, SoftDeletes;

    protected $appends = ['slug'];

    public function getSlugAttribute($value){
        return Str::slug($this->name_ar);
    }

    public function capitalGovernorates()
    {
        return $this->belongsTo(CapitalGovernorate::class, 'capital_governorate_id');
    }

    public function occasionDepartments()
    {
        return $this->belongsTo(OccasionDepartment::class, 'occasion_department_id');
    }

    //scopes
    public function scopeActive($query)
    {
        return $query->where('status', '1');
    }
}
