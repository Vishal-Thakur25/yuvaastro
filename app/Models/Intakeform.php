<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Intakeform extends Model
{
    use HasFactory;

    protected $table = 'intakeform';

    protected $fillable = [
        'name',
        'phoneNumber',
        'countryCode',
        'gender',
        'birthDate',
        'birthTime',
        'birthPlace',
        'latitude',
        'longitude',
        'timezone',
        'maritalStatus',
        'occupation',
        'topicOfConcern',
        'partnerName',
        'partnerBirthDate',
        'partnerBirthTime',
        'partnerBirthPlace',
        'userId',
    ];
}
