<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'classification',
        'registration_type',
        'registration_fee',
        'conducted_by',
        'hours',
        'start_date',
        'end_date',
        'with_cert',
        'certificate_path',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'with_cert' => 'boolean',
    ];
}
