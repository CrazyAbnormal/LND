<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_log_in_and_are_redirected_to_dashboard(): void
    {
        $user = User::create([
            'name' => 'DAR Records',
            'email' => 'dar.records@gmail.com',
            'password' => Hash::make('dar-records'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'dar-records',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }
}
