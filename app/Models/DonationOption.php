<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'amount',
        'description',
        'status',
        'display_order',
    ];
}
