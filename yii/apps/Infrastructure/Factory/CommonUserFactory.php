<?php

namespace app\apps\Infrastructure\Factory;

use app\apps\Domain\Entity\User\AuthEntity;
use app\apps\Domain\Entity\UserEntity;
use app\apps\Domain\Factory\UserFactoryInterface;
use app\apps\Domain\ValueObject\EmailValue;
use app\apps\Domain\ValueObject\FullnameValue;
use app\apps\Domain\ValueObject\PasswordValue;
use app\apps\Domain\ValueObject\PhoneValue;
use app\apps\Domain\ValueObject\StringValue;

class CommonUserFactory implements UserFactoryInterface
{
    public function createAuth(string $passwordHash, string $authKey, ?string $emailConfirmToken, ?string $lastLogin): AuthEntity
    {
        $lastLogin = $lastLogin ? new \DateTime($lastLogin) : null;
        $emailConfirmToken = $emailConfirmToken ? new StringValue($emailConfirmToken) : null;

        return new AuthEntity(new PasswordValue($passwordHash), new StringValue($authKey), $emailConfirmToken, $lastLogin);
    }
}