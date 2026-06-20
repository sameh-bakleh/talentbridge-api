<?php

namespace App\Application\Identity;

use App\Domain\Identity\Enums\UserRole;
use App\Infrastructure\Observability\AuditLogger;
use App\Infrastructure\Persistence\Models\CandidateProfile;
use App\Infrastructure\Persistence\Models\Company;
use App\Infrastructure\Persistence\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final class RegisterUserAction
{
    public function __construct(private AuditLogger $audit) {}

    public function execute(string $name, string $email, string $password, UserRole $role): User
    {
        if (User::query()->where('email', $email)->exists()) {
            throw ValidationException::withMessages(['email' => ['Email already registered.']]);
        }

        $user = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
        ]);

        if ($role === UserRole::Candidate) {
            CandidateProfile::query()->create(['user_id' => $user->id]);
        }

        if ($role === UserRole::Company) {
            Company::query()->create([
                'owner_id' => $user->id,
                'name' => $name.' GmbH',
                'city' => 'Berlin',
            ]);
        }

        $this->audit->log($user, 'user.registered', User::class, $user->id, ['role' => $role->value]);

        return $user;
    }
}
