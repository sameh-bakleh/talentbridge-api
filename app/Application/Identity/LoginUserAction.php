<?php

namespace App\Application\Identity;

use App\Infrastructure\Observability\AuditLogger;
use App\Infrastructure\Persistence\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final class LoginUserAction
{
    public function __construct(private AuditLogger $audit) {}

    /**
     * @return array{user: User, token: string}
     */
    public function execute(string $email, string $password): array
    {
        $user = User::query()->where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages(['email' => ['Invalid credentials.']]);
        }

        $token = $user->createToken('talentbridge')->plainTextToken;
        $this->audit->log($user, 'user.login', User::class, $user->id);

        return ['user' => $user, 'token' => $token];
    }
}
