<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PreListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'last_name',
        'first_name',
        'middle_name',
        'address',
        'contact_number',
        'sex',
        'civil_status',
        'spouse_name',
        'date_of_birth',
        'age',
        'birthplace',
        'nationality',
        'religion',
        'occupation',
        'employer',
        'employer_address',
        'employer_contact',
        'father_name',
        'father_address',
        'father_occupation',
        'mother_maiden_name',
        'mother_address',
        'mother_occupation',
        'reason',
        'health_insurance', // enum: PhilHealth | Non-PhilHealth
        'status',           // pending | confirmed
        'queue_number',
        'type',             // pre-listing | walk-in
    ];
}
