<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_admin_page_requires_a_login(): void
    {
        foreach (['', '/main', '/menus/list', '/posts/list', '/products/list', '/sliders/list', '/customers'] as $path) {
            $this->get('/admin'.$path)->assertRedirect('/admin/users/login');
        }

        $this->post('/admin/upload/services')->assertRedirect('/admin/users/login');
        $this->delete('/admin/products/destroy', ['id' => 1])->assertRedirect('/admin/users/login');
    }

    public function test_an_admin_can_sign_in_and_out(): void
    {
        $user = User::factory()->create();
        $this->get('/admin/users/login')->assertOk();
        $sessionId = session()->getId();

        $this->post('/admin/users/login/store', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($sessionId, session()->getId());

        $this->get('/admin')->assertOk()->assertSee($user->name);
        $this->get('/admin/users/login')->assertRedirect('/admin');

        $this->post('/admin/users/logout')->assertRedirect('/admin/users/login');
        $this->assertGuest();
    }

    public function test_repeated_failures_are_blocked(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $attempt) {
            $this->post('/admin/users/login/store', ['email' => $user->email, 'password' => 'wrong'])
                ->assertSessionHas('error');
        }

        $this->post('/admin/users/login/store', ['email' => $user->email, 'password' => 'password'])
            ->assertTooManyRequests();
        $this->assertGuest();
    }

    public function test_the_create_admin_command(): void
    {
        $question = 'Password (at least 8 characters)';

        $this->artisan('shop:create-admin', ['email' => 'owner@example.com'])
            ->expectsQuestion($question, 'short')
            ->assertFailed();
        $this->artisan('shop:create-admin', ['email' => 'owner@example.com'])
            ->expectsQuestion($question, 'long enough')
            ->assertSuccessful();

        $this->post('/admin/users/login/store', ['email' => 'owner@example.com', 'password' => 'long enough']);
        $this->assertAuthenticated();
    }
}
