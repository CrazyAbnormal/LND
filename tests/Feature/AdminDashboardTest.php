<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\Employee;
use App\Models\EmploymentStatus;
use App\Models\SalaryGrade;
use App\Models\Training;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_users_see_the_admin_panel_on_dashboard(): void
    {
        $admin = User::create([
            'name' => 'DAR Records',
            'email' => 'dar.records@gmail.com',
            'account_type' => 'admin',
            'password' => Hash::make('dar-records'),
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Employee List');
        $response->assertSee('Accounts');
        $response->assertSee('DAR Records');
    }

    public function test_admin_users_can_open_the_employee_list_panel(): void
    {
        $admin = User::create([
            'name' => 'DAR Records',
            'email' => 'dar.records@gmail.com',
            'account_type' => 'admin',
            'password' => Hash::make('dar-records'),
        ]);

        $response = $this->actingAs($admin)->get('/employee-list');

        $response->assertOk();
        $response->assertSee('Employee List');
        $response->assertSee('Accounts are linked later from the Accounts page.');
    }

    public function test_admin_users_can_open_the_trainings_panel_and_see_employee_submissions(): void
    {
        $admin = User::create([
            'name' => 'DAR Records',
            'email' => 'dar.records@gmail.com',
            'account_type' => 'admin',
            'password' => Hash::make('dar-records'),
        ]);

        $employeeUser = User::create([
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
            'password' => Hash::make('nestNadine'),
        ]);

        $division = Division::create([
            'division_name' => 'Support to Operations Division',
            'short_name' => 'STOD',
        ]);

        $salaryGrade = SalaryGrade::create([
            'salary_grade' => '11',
        ]);

        $employmentStatus = EmploymentStatus::create([
            'employment_status' => 'Regular',
            'short_name' => 'REG',
        ]);

        Employee::create([
            'name' => 'Sala-ug, Nest Nadine C.',
            'user_id' => $employeeUser->id,
            'id_number' => 'NR3489-0007',
            'division_id' => $division->id,
            'plantilla_position' => 'ARPO I',
            'designation' => 'ARPO I',
            'salary_grade_id' => $salaryGrade->id,
            'number_of_lnd_attended' => 5,
            'employee_status_id' => (string) $employmentStatus->id,
        ]);

        Training::create([
            'user_id' => $employeeUser->id,
            'title' => 'ORAOHRA',
            'classification' => 'Supervisory',
            'registration_type' => 'Registration',
            'registration_fee' => 0,
            'conducted_by' => 'CSC IX',
            'hours' => 8,
            'start_date' => '2026-05-01',
            'end_date' => '2026-05-01',
            'with_cert' => true,
        ]);

        $response = $this->actingAs($admin)->get('/trainings');

        $response->assertOk();
        $response->assertSee('Trainings');
        $response->assertSee('ORAOHRA');
        $response->assertSee('SUPERVISORY');
        $response->assertSee('REGISTRATION');
        $response->assertSee('CSC IX');
        $response->assertSee('Sala-ug, Nest Nadine C.');
        $response->assertSee('Y');
    }

    public function test_admin_users_can_edit_training_records_from_the_trainings_panel(): void
    {
        $admin = User::create([
            'name' => 'DAR Records',
            'email' => 'dar.records@gmail.com',
            'account_type' => 'admin',
            'password' => Hash::make('dar-records'),
        ]);

        $employeeUser = User::create([
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
            'password' => Hash::make('nestNadine'),
        ]);

        $division = Division::create([
            'division_name' => 'Support to Operations Division',
            'short_name' => 'STOD',
        ]);

        $salaryGrade = SalaryGrade::create([
            'salary_grade' => '11',
        ]);

        $employmentStatus = EmploymentStatus::create([
            'employment_status' => 'Regular',
            'short_name' => 'REG',
        ]);

        Employee::create([
            'name' => 'Sala-ug, Nest Nadine C.',
            'user_id' => $employeeUser->id,
            'id_number' => 'NR3489-0007',
            'division_id' => $division->id,
            'plantilla_position' => 'ARPO I',
            'designation' => 'ARPO I',
            'salary_grade_id' => $salaryGrade->id,
            'number_of_lnd_attended' => 5,
            'employee_status_id' => (string) $employmentStatus->id,
        ]);

        $training = Training::create([
            'user_id' => $employeeUser->id,
            'title' => 'ORAOHRA',
            'classification' => 'Supervisory',
            'registration_type' => 'Registration',
            'registration_fee' => 500,
            'conducted_by' => 'CSC IX',
            'hours' => 8,
            'start_date' => '2026-05-01',
            'end_date' => '2026-05-01',
            'with_cert' => true,
            'certificate_path' => 'certificates/sample-certificate.jpg',
        ]);

        $response = $this->actingAs($admin)->put("/trainings/{$training->id}", [
            'training_form_mode' => 'edit',
            'training_record_id' => $training->id,
            'title' => 'Records Management Refresher',
            'classification' => 'Technical',
            'registration_type' => 'In-House',
            'registration_fee' => '250.50',
            'conducted_by' => 'DARPO ZDS',
            'hours' => 12,
            'start_date' => '2026-05-03',
            'end_date' => '2026-05-04',
            'with_cert' => 'no',
        ]);

        $response->assertRedirect('/trainings');
        $this->assertDatabaseHas('trainings', [
            'id' => $training->id,
            'user_id' => $employeeUser->id,
            'title' => 'Records Management Refresher',
            'classification' => 'Technical',
            'registration_type' => 'In-House',
            'registration_fee' => 250.50,
            'conducted_by' => 'DARPO ZDS',
            'hours' => 12,
            'with_cert' => false,
            'certificate_path' => null,
        ]);

        $training->refresh();

        $this->assertSame('2026-05-03', $training->start_date?->format('Y-m-d'));
        $this->assertSame('2026-05-04', $training->end_date?->format('Y-m-d'));
    }

    public function test_admin_users_can_create_an_employee_without_linking_an_account_first(): void
    {
        $admin = User::create([
            'name' => 'DAR Records',
            'email' => 'dar.records@gmail.com',
            'account_type' => 'admin',
            'password' => Hash::make('dar-records'),
        ]);

        $division = Division::create([
            'division_name' => 'Support to Operations Division',
            'short_name' => 'STOD',
        ]);

        $salaryGrade = SalaryGrade::create([
            'salary_grade' => '11',
        ]);

        $employmentStatus = EmploymentStatus::create([
            'employment_status' => 'Regular',
            'short_name' => 'REG',
        ]);

        $response = $this->actingAs($admin)->post('/employee-list', [
            'name' => 'Nest Nadine Sala-ug',
            'id_number' => 'NR3489-0007',
            'division_id' => $division->id,
            'plantilla_position' => 'ARPO I',
            'designation' => 'ARPO I',
            'salary_grade_id' => $salaryGrade->id,
            'number_of_lnd_attended' => 5,
            'employee_status_id' => (string) $employmentStatus->id,
        ]);

        $response->assertRedirect('/employee-list');
        $this->assertDatabaseHas('employee', [
            'name' => 'Nest Nadine Sala-ug',
            'id_number' => 'NR3489-0007',
            'user_id' => null,
        ]);
    }

    public function test_admin_users_can_create_an_account_for_an_existing_employee_and_link_it(): void
    {
        $admin = User::create([
            'name' => 'DAR Records',
            'email' => 'dar.records@gmail.com',
            'account_type' => 'admin',
            'password' => Hash::make('dar-records'),
        ]);

        $division = Division::create([
            'division_name' => 'Support to Operations Division',
            'short_name' => 'STOD',
        ]);

        $salaryGrade = SalaryGrade::create([
            'salary_grade' => '11',
        ]);

        $employmentStatus = EmploymentStatus::create([
            'employment_status' => 'Regular',
            'short_name' => 'REG',
        ]);

        $employee = Employee::create([
            'name' => 'Nest Nadine Sala-ug',
            'user_id' => null,
            'id_number' => 'NR3489-0007',
            'division_id' => $division->id,
            'plantilla_position' => 'ARPO I',
            'designation' => 'ARPO I',
            'salary_grade_id' => $salaryGrade->id,
            'number_of_lnd_attended' => 5,
            'employee_status_id' => (string) $employmentStatus->id,
        ]);

        $response = $this->actingAs($admin)->post('/accounts', [
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'password' => 'nestNadine',
            'account_type' => 'user',
            'linked_employee_id' => $employee->id,
        ]);

        $response->assertRedirect('/accounts');
        $this->assertDatabaseHas('users', [
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
        ]);

        $linkedUser = User::query()->where('email', 'nadine@dar.sur.com')->firstOrFail();

        $this->assertDatabaseHas('employee', [
            'id' => $employee->id,
            'user_id' => $linkedUser->id,
        ]);
    }

    public function test_regular_users_cannot_open_admin_panels(): void
    {
        $user = User::create([
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
            'password' => Hash::make('nestNadine'),
        ]);

        $response = $this->actingAs($user)->get('/accounts');

        $response->assertForbidden();
    }
}
