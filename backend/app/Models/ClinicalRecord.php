<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClinicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_name',
        'note_type',
        'author',
        'last_updated_by',
        'last_updated',
        'pdf_file',
    ];
}
