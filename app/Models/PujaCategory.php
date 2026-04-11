<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PujaCategory extends Model
{
    use HasFactory;

    protected $table = 'puja_categories';
    protected $fillable = [
        'name',
        'image',
        'card_badge_text',
        'card_description',
        'sequence',
    ];

    public function pujas()
    {
        return $this->hasMany(Puja::class);
    }

    public function groupPujas()
    {
        return $this->hasMany(GroupPuja::class, 'category_id');
    }
}
