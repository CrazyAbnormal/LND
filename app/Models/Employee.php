<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;
    protected $table = 'employee';
    protected $fillable = [
       'Full_name',
       'user_id',
       'id_number',
       'division_id',
       'plantilla_position',
       'designation',
       'salary_grade_id',
       'number_of_lnd_attended',
       'employment_status_id',
       'remarks',
       'short_man',
    ];
}
