<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhotoContestVote extends Model
{
    use HasFactory;

    protected $fillable = [
        'photo_contest_id',
        'ip_address',
        'date',
        'status',
    ];
}
