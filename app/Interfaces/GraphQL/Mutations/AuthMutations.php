<?php

namespace App\Interfaces\GraphQL\Mutations;

use App\Application\Identity\LoginUserAction;
use App\Application\Identity\RegisterUserAction;
use App\Domain\Identity\Enums\UserRole;
use App\Infrastructure\GraphQL\GraphQLEnum;

final class RegisterMutation
{
    public function __construct(private RegisterUserAction $register) {}

    public function __invoke($_, array $args): array
    {
        $role = GraphQLEnum::parse(UserRole::class, $args['role']);
        $user = $this->register->execute(
            $args['name'],
            $args['email'],
            $args['password'],
            $role,
        );

        $token = $user->createToken('talentbridge')->plainTextToken;

        return ['token' => $token, 'user' => $user];
    }
}

final class LoginMutation
{
    public function __construct(private LoginUserAction $login) {}

    public function __invoke($_, array $args): array
    {
        $result = $this->login->execute($args['email'], $args['password']);

        return ['token' => $result['token'], 'user' => $result['user']];
    }
}

final class LogoutMutation
{
    public function __invoke($_, array $args): bool
    {
        auth()->user()?->currentAccessToken()?->delete();

        return true;
    }
}
