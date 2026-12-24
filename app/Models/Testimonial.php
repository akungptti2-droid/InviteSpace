<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'couple_name',
        'city',
        'theme_used',
        'quote',
        'rating',
        'avatar_initials',
    ];
}
