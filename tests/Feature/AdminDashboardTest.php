<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\Employee;
use App\Models\EmploymentStatus;
use App\Models\SalaryGrade;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_clickable_sections(): void
    {
        $user = $this->createAdminUser();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Dashboard');
        $response->assertSee('Employee List');
        $response->assertSee('Accounts');
        $response->assertSee('Trainings');
    }

    public function test_employee_list_route_shows_empty_table_layout(): void
    {
        $user = $this->createAdminUser();

        $response = $this->actingAs($user)->get('/employee-list');

        $response->assertOk();
        $response->assertSee('Employee List');
        $response->assertSee('PLANTILLA POSITION');
        $response->assertSee('EMPLOYMENT STATUS');
    }

    public function test_employee_list_reads_employee_records_from_the_database(): void
    {
        $admin = $this->createAdminUser();
        $linkedUser = User::create([
            'name' => 'Linked Employee User',
            'email' => 'employee.user@example.com',
            'account_type' => 'user',
            'password' => bcrypt('secret-user'),
        ]);

        [$division, $salaryGrade, $employmentStatus] = $this->createEmployeeDependencies();

        Employee::create([
            'name' => 'Nadine Employee',
            'user_id' => $linkedUser->id,
            'id_number' => 'EMP-001',
            'division_id' => $division->id,
            'plantilla_position' => 'Administrative Aide VI',
            'designation' => 'Records Officer',
            'salary_grade_id' => $salaryGrade->id,
            'number_of_lnd_attended' => 4,
            'employee_status_id' => $employmentStatus->id,
        ]);

        $response = $this->actingAs($admin)->get('/employee-list');

        $response->assertOk();
        $response->assertSee('Nadine Employee');
        $response->assertSee('EMP-001');
        $response->assertSee('Administrative Aide VI');
        $response->assertSee('Regular');
    }

    public function test_employee_list_form_uses_database_lookup_tables_for_dropdowns(): void
    {
        $admin = $this->createAdminUser();

        Division::create([
            'division_name' => 'Program Beneficiaries Development Division',
            'short_name' => 'PBDD',
        ]);

        SalaryGrade::create([
            'salary_grade' => 15,
        ]);

        EmploymentStatus::create([
            'employment_status' => 'Coterminus',
            'short_name' => 'Coterm',
        ]);

        $response = $this->actingAs($admin)->get('/employee-list');

        $response->assertOk();
        $response->assertSee('Select a division');
        $response->assertSee('Program Beneficiaries Development Division');
        $response->assertSee('Select salary grade');
        $response->assertSee('15');
        $response->assertSee('Select employment status');
        $response->assertSee('Coterminus');
    }

    public function test_admin_can_store_employee_records_from_the_employee_list(): void
    {
        $admin = $this->createAdminUser();
        $linkedUser = User::create([
            'name' => 'Employee Account',
            'email' => 'employee.account@example.com',
            'account_type' => 'user',
            'password' => bcrypt('secret-user'),
        ]);

        [$division, $salaryGrade, $employmentStatus] = $this->createEmployeeDependencies();

        $response = $this->actingAs($admin)->post('/employee-list', [
            'form_mode' => 'create',
            'name' => 'Amina Bidin',
            'user_id' => $linkedUser->id,
            'id_number' => 'EMP-101',
            'division_id' => $division->id,
            'plantilla_position' => 'Development Management Officer II',
            'designation' => 'Planning Officer',
            'salary_grade_id' => $salaryGrade->id,
            'number_of_lnd_attended' => 2,
            'employee_status_id' => $employmentStatus->id,
        ]);

        $response->assertRedirect('/employee-list');
        $this->assertDatabaseHas('employee', [
            'name' => 'Amina Bidin',
            'user_id' => $linkedUser->id,
            'id_number' => 'EMP-101',
            'division_id' => $division->id,
            'plantilla_position' => 'Development Management Officer II',
            'designation' => 'Planning Officer',
            'salary_grade_id' => $salaryGrade->id,
            'number_of_lnd_attended' => 2,
            'employee_status_id' => (string) $employmentStatus->id,
        ]);
    }

    public function test_admin_can_update_employee_records_from_the_employee_list(): void
    {
        $admin = $this->createAdminUser();
        $linkedUser = User::create([
            'name' => 'Original Employee User',
            'email' => 'original.employee@example.com',
            'account_type' => 'user',
            'password' => bcrypt('secret-user'),
        ]);
        $replacementUser = User::create([
            'name' => 'Updated Employee User',
            'email' => 'updated.employee@example.com',
            'account_type' => 'user',
            'password' => bcrypt('secret-user'),
        ]);

        [$division, $salaryGrade, $employmentStatus] = $this->createEmployeeDependencies();
        $newDivision = Division::create([
            'division_name' => 'Support to Operations Division',
            'short_name' => 'STOD',
        ]);
        $newSalaryGrade = SalaryGrade::create([
            'salary_grade' => 18,
        ]);
        $newEmploymentStatus = EmploymentStatus::create([
            'employment_status' => 'Contract of Service',
            'short_name' => 'COS',
        ]);

        $employee = Employee::create([
            'name' => 'Old Employee Name',
            'user_id' => $linkedUser->id,
            'id_number' => 'EMP-201',
            'division_id' => $division->id,
            'plantilla_position' => 'Administrative Officer',
            'designation' => 'Records Officer II',
            'salary_grade_id' => $salaryGrade->id,
            'number_of_lnd_attended' => 1,
            'employee_status_id' => $employmentStatus->id,
        ]);

        $response = $this->actingAs($admin)->put("/employee-list/{$employee->id}", [
            'form_mode' => 'edit',
            'employee_record_id' => $employee->id,
            'name' => 'Updated Employee Name',
            'user_id' => $replacementUser->id,
            'id_number' => 'EMP-202',
            'division_id' => $newDivision->id,
            'plantilla_position' => 'Senior Agrarian Reform Program Technologist',
            'designation' => 'Training Coordinator',
            'salary_grade_id' => $newSalaryGrade->id,
            'number_of_lnd_attended' => 9,
            'employee_status_id' => $newEmploymentStatus->id,
        ]);

        $response->assertRedirect('/employee-list');
        $this->assertDatabaseHas('employee', [
            'id' => $employee->id,
            'name' => 'Updated Employee Name',
            'user_id' => $replacementUser->id,
            'id_number' => 'EMP-202',
            'division_id' => $newDivision->id,
            'plantilla_position' => 'Senior Agrarian Reform Program Technologist',
            'designation' => 'Training Coordinator',
            'salary_grade_id' => $newSalaryGrade->id,
            'number_of_lnd_attended' => 9,
            'employee_status_id' => (string) $newEmploymentStatus->id,
        ]);
    }

    public function test_admin_can_delete_selected_employee_records(): void
    {
        $admin = $this->createAdminUser();
        $linkedUser = User::create([
            'name' => 'Delete Me User',
            'email' => 'delete.me@example.com',
            'account_type' => 'user',
            'password' => bcrypt('secret-user'),
        ]);

        [$division, $salaryGrade, $employmentStatus] = $this->createEmployeeDependencies();

        $employee = Employee::create([
            'name' => 'Delete Me',
            'user_id' => $linkedUser->id,
            'id_number' => 'EMP-301',
            'division_id' => $division->id,
            'plantilla_position' => 'Clerk',
            'designation' => 'Clerk',
            'salary_grade_id' => $salaryGrade->id,
            'number_of_lnd_attended' => 0,
            'employee_status_id' => $employmentStatus->id,
        ]);

        $response = $this->actingAs($admin)->delete('/employee-list', [
            'ids' => [$employee->id],
        ]);

        $response->assertRedirect('/employee-list');
        $this->assertDatabaseMissing('employee', [
            'id' => $employee->id,
        ]);
    }

    public function test_accounts_route_separates_admin_and_user_accounts(): void
    {
        $admin = $this->createAdminUser();

        User::create([
            'name' => 'Admin Two',
            'email' => 'admin.two@example.com',
            'account_type' => 'admin',
            'password' => bcrypt('secret-admin'),
        ]);

        User::create([
            'name' => 'User One',
            'email' => 'user.one@example.com',
            'account_type' => 'user',
            'password' => bcrypt('secret-user'),
        ]);

        $response = $this->actingAs($admin)->get('/accounts');

        $response->assertOk();
        $response->assertSee('Admin Accounts');
        $response->assertSee('User Accounts');
        $response->assertSee('Admin Two');
        $response->assertSee('user.one@example.com');
        $response->assertSee('Password');
    }

    public function test_admin_can_store_accounts_from_the_accounts_page(): void
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->post('/accounts', [
            'account_form_mode' => 'create',
            'name' => 'Created User',
            'email' => 'created.user@example.com',
            'password' => 'created-secret',
            'account_type' => 'user',
        ]);

        $response->assertRedirect('/accounts');

        $createdUser = User::where('email', 'created.user@example.com')->first();

        $this->assertNotNull($createdUser);
        $this->assertSame('Created User', $createdUser->name);
        $this->assertSame('user', $createdUser->account_type);
        $this->assertTrue(Hash::check('created-secret', $createdUser->password));
    }

    public function test_admin_can_update_accounts_from_the_accounts_page(): void
    {
        $admin = $this->createAdminUser();
        $account = User::create([
            'name' => 'Account Before',
            'email' => 'account.before@example.com',
            'account_type' => 'user',
            'password' => bcrypt('before-secret'),
        ]);

        $response = $this->actingAs($admin)->put("/accounts/{$account->id}", [
            'account_form_mode' => 'edit',
            'account_record_id' => $account->id,
            'name' => 'Account After',
            'email' => 'account.after@example.com',
            'password' => 'after-secret',
            'account_type' => 'admin',
        ]);

        $response->assertRedirect('/accounts');

        $account->refresh();

        $this->assertSame('Account After', $account->name);
        $this->assertSame('account.after@example.com', $account->email);
        $this->assertSame('admin', $account->account_type);
        $this->assertTrue(Hash::check('after-secret', $account->password));
    }

    public function test_admin_can_delete_selected_accounts_from_the_accounts_page(): void
    {
        $admin = $this->createAdminUser();
        $accountToDelete = User::create([
            'name' => 'Delete This User',
            'email' => 'delete.this.user@example.com',
            'account_type' => 'user',
            'password' => bcrypt('delete-secret'),
        ]);

        $response = $this->actingAs($admin)->delete('/accounts', [
            'ids' => [$accountToDelete->id],
        ]);

        $response->assertRedirect('/accounts');
        $this->assertDatabaseMissing('users', [
            'id' => $accountToDelete->id,
        ]);
    }

    public function test_admin_cannot_delete_the_current_signed_in_account(): void
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->delete('/accounts', [
            'ids' => [$admin->id],
        ]);

        $response->assertRedirect('/accounts');
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'email' => 'dar.records@gmail.com',
        ]);
    }

    private function createAdminUser(): User
    {
        return User::create([
            'name' => 'DAR Records',
            'email' => 'dar.records@gmail.com',
            'account_type' => 'admin',
            'password' => bcrypt('dar-records'),
        ]);
    }

    private function createEmployeeDependencies(): array
    {
        $division = Division::create([
            'division_name' => 'Land Tenure and Improvement Division',
            'short_name' => 'LTID',
        ]);

        $salaryGrade = SalaryGrade::create([
            'salary_grade' => 11,
        ]);

        $employmentStatus = EmploymentStatus::create([
            'employment_status' => 'Regular',
            'short_name' => 'R',
        ]);

        return [$division, $salaryGrade, $employmentStatus];
    }
}
