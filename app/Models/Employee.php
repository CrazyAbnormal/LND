<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'employee';

    protected $fillable = [
        'name',
        'user_id',
        'id_number',
        'division_id',
        'plantilla_position',
        'designation',
        'salary_grade_id',
        'number_of_lnd_attended',
        'employee_status_id',
    ];

    protected $casts = [
        'number_of_lnd_attended' => 'integer',
    ];

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function salaryGrade()
    {
        return $this->belongsTo(SalaryGrade::class);
    }

    public function employmentStatus()
    {
        return $this->belongsTo(EmploymentStatus::class, 'employee_status_id');
    }
}
