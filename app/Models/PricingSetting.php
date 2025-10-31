<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingSetting extends Model
{
    protected $fillable = [
        'consultation_fee',
        'monthly_visit_fee',
        'restart_fee',
    ];
}
