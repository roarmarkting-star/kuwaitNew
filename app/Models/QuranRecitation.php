<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class QuranRecitation extends Model
{
    use HasFactory, SoftDeletes;

    protected $appends = ['slug', 'vote_count'];

    public function getSlugAttribute($value){
        return Str::slug($this->name);
    }

    public function getVoteCountAttribute($value)
    {
        return $this->quranRecitationVotes()->count();
    }

    public function capitalGovernorates()
    {
        return $this->belongsTo(CapitalGovernorate::class, 'capital_governorate_id');
    }

    public function quranRecitationVotes()
    {
        return $this->hasMany(QuranRecitationVote::class);
    }

    //scopes
    public function scopeActive($query)
    {
        return $query->where('status', '1');
    }
}
