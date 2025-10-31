<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUsSetting extends Model
{
    protected $fillable = [
        'card1_title',
        'card1_content',
        'card2_title',
        'card2_content',
    ];
}
