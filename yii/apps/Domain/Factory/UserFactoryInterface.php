<?php

namespace app\apps\Domain\Factory;

use app\apps\Domain\Entity\User\AuthEntity;

interface UserFactoryInterface
{
    public function createAuth(string $passwordHash, string $authKey, ?string $emailConfirmToken, ?string $lastLogin): AuthEntity;
}