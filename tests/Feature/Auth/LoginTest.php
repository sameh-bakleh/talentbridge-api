<?php

namespace Tests\Feature\Auth;

use App\Domain\Identity\Enums\UserRole;
use App\Infrastructure\Persistence\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_token_for_valid_credentials(): void
    {
        User::factory()->candidate()->create([
            'email' => 'candidate@talentbridge.demo',
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/graphql', [
            'query' => <<<'GQL'
                mutation {
                  login(email: "candidate@talentbridge.demo", password: "password") {
                    token
                    user { email role }
                  }
                }
            GQL,
        ]);

        $response->assertOk();
        $response->assertJsonPath('data.login.user.email', 'candidate@talentbridge.demo');
        $this->assertNotEmpty($response->json('data.login.token'));
    }

    public function test_login_fails_for_invalid_credentials(): void
    {
        User::factory()->candidate()->create(['email' => 'candidate@talentbridge.demo']);

        $response = $this->postJson('/graphql', [
            'query' => 'mutation { login(email: "candidate@talentbridge.demo", password: "wrong") { token } }',
        ]);

        $response->assertOk();
        $this->assertNotNull($response->json('errors'));
    }
}
