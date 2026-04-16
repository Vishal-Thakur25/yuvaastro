<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Puja extends Model
{
    use HasFactory;

    protected $table = 'pujas';

    protected $fillable = [
        'category_id',
        'sub_category_id',
        'puja_title',
        'puja_subtitle',
        'puja_place',
        'long_description',
        'puja_benefits',
        'puja_images',
        'package_id',
        'puja_start_datetime',
        'puja_end_datetime',
        'slug',
        'astrologerId',
        'created_by',
        'puja_price',
        'puja_status',
        'puja_duration',
        'isPujaEnded',
        'actual_puja_endtime',
        'isAdminApproved',
        'sequence'
    ];

    protected $casts = [
        'puja_benefits' => 'array',
        'puja_images' => 'array',
        'package_id' => 'array',
    ];

    public function package()
    {
        $packageIds = $this->package_id;

        if (is_string($packageIds)) {
            $decodedPackageIds = json_decode($packageIds, true);
            $packageIds = json_last_error() === JSON_ERROR_NONE ? $decodedPackageIds : [$packageIds];
        }

        if (empty($packageIds)) {
            return collect();
        }

        if (!is_array($packageIds)) {
            $packageIds = [$packageIds];
        }

        $packageIds = array_values(array_filter($packageIds, static function ($packageId) {
            return $packageId !== null && $packageId !== '';
        }));

        if ($packageIds === []) {
            return collect();
        }

        return Pujapackage::whereIn('id', $packageIds)->get();
    }

    public function astrologer()
    {
        return Astrologer::where('id', $this->astrologerId)->first();
    }

    public function category()
    {
        return $this->hasOne(PujaCategory::class, 'id', localKey: 'category_id');
    }


    public function singlepackage($puja_package_id)
    {
        return Pujapackage::where('id', $puja_package_id)->first();
    }


    public function astrologerRelation()
    {
        return $this->belongsTo(Astrologer::class, 'astrologerId');
    }

    public function chadhavas()
    {
        return $this->hasMany(PujaChadhava::class, 'puja_id')->where('isActive', true);
    }
}
