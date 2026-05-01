<?php

namespace Tests\Feature;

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
        $response->assertSee('Use the add icon to create an employee record.');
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
