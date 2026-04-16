<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupPuja extends Model
{
    use HasFactory;

    protected $table = 'group_pujas';

    protected $fillable = [
        'puja_name',
        'slug',
        'puja_description',
        'place',
        'puja_start_time',
        'puja_benefits',
        'puja_image',
        'puja_status',
        'created_by',
        'puja_price',
        'category_id',
        'zoom_link',
        'extra_images',
    ];

    protected $casts = [
        'puja_start_time' => 'datetime',
        'puja_status' => 'boolean',
        'extra_images' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(PujaCategory::class, 'category_id');
    }

    public function chadhavas()
    {
        return $this->hasMany(PujaChadhava::class, 'group_puja_id')->where('isActive', 1);
    }
}
