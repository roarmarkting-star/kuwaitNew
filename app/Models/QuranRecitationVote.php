<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuranRecitationVote extends Model
{
    use HasFactory;

    protected $fillable = [
        'quran_recitation_id',
        'ip_address',
        'date',
        'status',
    ];
}
