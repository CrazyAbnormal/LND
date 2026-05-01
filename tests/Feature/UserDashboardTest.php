<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\Employee;
use App\Models\EmploymentStatus;
use App\Models\SalaryGrade;
use App\Models\Training;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class UserDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_can_view_the_user_dashboard(): void
    {
        $user = User::create([
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
            'password' => bcrypt('nestNadine'),
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirect('/user/trainings');
    }

    public function test_user_dashboard_alias_route_redirects_to_trainings(): void
    {
        $user = User::create([
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
            'password' => bcrypt('nestNadine'),
        ]);

        $response = $this->actingAs($user)->get('/user');

        $response->assertRedirect('/user/trainings');
    }

    public function test_trainings_route_shows_the_user_trainings_page(): void
    {
        $user = User::create([
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
            'password' => bcrypt('nestNadine'),
        ]);

        $response = $this->actingAs($user)->get('/user/trainings');

        $response->assertOk();
        $response->assertSee('My Trainings');
        $response->assertSee('Nest Nadine Sala-ug');
        $response->assertSee('Add Trainings');
    }

    public function test_authenticated_users_can_store_trainings(): void
    {
        $user = User::create([
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
            'password' => bcrypt('nestNadine'),
        ]);

        $response = $this->actingAs($user)->post('/trainings', [
            'title' => 'Learning Session',
            'classification' => 'Technical',
            'registration_type' => 'In-House',
            'registration_fee' => '0',
            'conducted_by' => 'DARPO',
            'hours' => 8,
            'start_date' => '2026-05-01',
            'end_date' => '2026-05-02',
            'with_cert' => 'no',
        ]);

        $response->assertRedirect('/user/trainings');
        $this->assertDatabaseHas('trainings', [
            'user_id' => $user->id,
            'title' => 'Learning Session',
            'classification' => 'Technical',
            'registration_type' => 'In-House',
            'conducted_by' => 'DARPO',
            'hours' => 8,
        ]);
    }

    public function test_user_dashboard_shows_saved_trainings(): void
    {
        $user = User::create([
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
            'password' => bcrypt('nestNadine'),
        ]);

        Training::create([
            'user_id' => $user->id,
            'title' => 'Records Management',
            'classification' => 'Managerial',
            'registration_type' => 'Registration',
            'registration_fee' => 500,
            'conducted_by' => 'DAR Central Office',
            'hours' => 16,
            'start_date' => '2026-05-01',
            'end_date' => '2026-05-02',
            'with_cert' => true,
        ]);

        $response = $this->actingAs($user)->get('/user/trainings');

        $response->assertOk();
        $response->assertSee('Records Management');
    }

    public function test_authenticated_users_can_update_their_own_trainings(): void
    {
        $user = User::create([
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
            'password' => bcrypt('nestNadine'),
        ]);

        $training = Training::create([
            'user_id' => $user->id,
            'title' => 'Records Management',
            'classification' => 'Managerial',
            'registration_type' => 'Registration',
            'registration_fee' => 500,
            'conducted_by' => 'DAR Central Office',
            'hours' => 16,
            'start_date' => '2026-05-01',
            'end_date' => '2026-05-02',
            'with_cert' => true,
        ]);

        $response = $this->actingAs($user)->put("/user/trainings/{$training->id}", [
            'training_form_mode' => 'edit',
            'training_record_id' => $training->id,
            'title' => 'Updated Records Management',
            'classification' => 'Technical',
            'registration_type' => 'In-House',
            'registration_fee' => '0',
            'conducted_by' => 'DARPO ZDS',
            'hours' => 8,
            'start_date' => '2026-05-03',
            'end_date' => '2026-05-03',
            'with_cert' => 'no',
        ]);

        $response->assertRedirect('/user/trainings');
        $this->assertDatabaseHas('trainings', [
            'id' => $training->id,
            'user_id' => $user->id,
            'title' => 'Updated Records Management',
            'classification' => 'Technical',
            'registration_type' => 'In-House',
            'conducted_by' => 'DARPO ZDS',
            'hours' => 8,
            'with_cert' => false,
        ]);
    }

    public function test_authenticated_users_can_delete_their_own_trainings(): void
    {
        $user = User::create([
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
            'password' => bcrypt('nestNadine'),
        ]);

        $training = Training::create([
            'user_id' => $user->id,
            'title' => 'Records Management',
            'classification' => 'Managerial',
            'registration_type' => 'Registration',
            'registration_fee' => 500,
            'conducted_by' => 'DAR Central Office',
            'hours' => 16,
            'start_date' => '2026-05-01',
            'end_date' => '2026-05-02',
            'with_cert' => true,
        ]);

        $response = $this->actingAs($user)->delete("/user/trainings/{$training->id}");

        $response->assertRedirect('/user/trainings');
        $this->assertDatabaseMissing('trainings', [
            'id' => $training->id,
        ]);
    }

    public function test_user_information_panel_shows_the_linked_employee_record(): void
    {
        $user = User::create([
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
            'password' => bcrypt('nestNadine'),
        ]);

        $division = Division::create([
            'division_name' => 'Support to Operations',
            'short_name' => 'STO',
        ]);

        $salaryGrade = SalaryGrade::create([
            'salary_grade' => '11',
        ]);

        $employmentStatus = EmploymentStatus::create([
            'employment_status' => 'Permanent',
            'short_name' => 'PERM',
        ]);

        Employee::create([
            'name' => 'Nest Nadine Sala-ug',
            'user_id' => $user->id,
            'id_number' => 'DAR-2026-001',
            'division_id' => $division->id,
            'plantilla_position' => 'Administrative Aide III',
            'designation' => 'Records Staff',
            'salary_grade_id' => $salaryGrade->id,
            'number_of_lnd_attended' => 5,
            'employee_status_id' => (string) $employmentStatus->id,
        ]);

        $response = $this->actingAs($user)->get('/user/information');

        $response->assertOk();
        $response->assertSee('User Information');
        $response->assertSee('DAR-2026-001');
        $response->assertSee('Support to Operations');
        $response->assertSee('Administrative Aide III');
        $response->assertSee('Records Staff');
        $response->assertSee('SG 11');
        $response->assertSee('Permanent');
    }

    public function test_settings_route_shows_the_settings_page(): void
    {
        $user = User::create([
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
            'password' => bcrypt('nestNadine'),
        ]);

        $response = $this->actingAs($user)->get('/user/settings');

        $response->assertOk();
        $response->assertSee('Change Profile Picture');
        $response->assertSee('Edit Username');
    }

    public function test_user_can_update_username_from_settings(): void
    {
        $user = User::create([
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
            'password' => bcrypt('nestNadine'),
        ]);

        $response = $this->actingAs($user)->patch('/user/settings/username', [
            'username' => 'nadine.records',
        ]);

        $response->assertRedirect('/user/settings');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'username' => 'nadine.records',
        ]);
    }

    public function test_user_can_update_profile_photo_from_settings(): void
    {
        $user = User::create([
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
            'password' => bcrypt('nestNadine'),
        ]);

        $response = $this->actingAs($user)->post('/user/settings/profile-photo', [
            'photo' => UploadedFile::fake()->image('avatar.jpg'),
        ]);

        $response->assertRedirect('/user/settings');
        $this->assertNotNull($user->fresh()->profile_photo_path);
    }
}
