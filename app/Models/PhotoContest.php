<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PhotoContest extends Model
{
    use HasFactory, SoftDeletes;

    protected $appends = ['slug', 'galleries', 'photo', 'vote_count'];

    public function getSlugAttribute($value){
        return Str::slug($this->name_ar);
    }

    public function getGalleriesAttribute($value){
        $galleries = explode(',',$this->picture);
        return $galleries;
    }

    public function getPhotoAttribute($value)
    {
        if (empty($this->galleries)) {
            return [];
        }
        return !empty($this->galleries) ? trim($this->galleries[0]) : null;
    }

    public function getVoteCountAttribute($value)
    {
        return $this->photoContestVotes()->count();
    }


    public function capitalGovernorates()
    {
        return $this->belongsTo(CapitalGovernorate::class, 'capital_governorate_id');
    }

    public function photoContestVotes()
    {
        return $this->hasMany(PhotoContestVote::class);
    }

    //scopes
    public function scopeActive($query)
    {
        return $query->where('status', '1');
    }

}


