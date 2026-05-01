<?php

namespace Tests\Feature;

use App\Models\Training;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

        $response->assertOk();
        $response->assertSee('My Trainings');
        $response->assertSee('Nest Nadine Sala-ug');
        $response->assertSee('Add Trainings');
    }

    public function test_user_dashboard_alias_route_shows_the_same_page(): void
    {
        $user = User::create([
            'name' => 'Nest Nadine Sala-ug',
            'email' => 'nadine@dar.sur.com',
            'account_type' => 'user',
            'password' => bcrypt('nestNadine'),
        ]);

        $response = $this->actingAs($user)->get('/user');

        $response->assertOk();
        $response->assertSee('My Trainings');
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

        $response->assertRedirect('/user');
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

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Records Management');
    }
}
