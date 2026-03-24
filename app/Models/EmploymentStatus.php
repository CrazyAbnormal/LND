<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmploymentStatus extends Model
{
    use HasFactory;
    protected $table = 'employment_status';
    protected $fillable = [
       'employment_status',
       'short_name',
    ];
}
