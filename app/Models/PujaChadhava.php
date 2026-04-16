<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PujaChadhava extends Model
{
    use HasFactory;

    protected $fillable = [
        'puja_id',
        'group_puja_id',
        'chadhava_name',
        'chadhava_price',
        'chadhava_image',
        'isActive',
    ];

    public function puja()
    {
        return $this->belongsTo(Puja::class, 'puja_id');
    }

    public function groupPuja()
    {
        return $this->belongsTo(GroupPuja::class, 'group_puja_id');
    }
}
