<?php

namespace app\apps\Domain\Entity\User;

use app\apps\Domain\ValueObject\PasswordValue;
use app\apps\Domain\ValueObject\StringValue;

class AuthEntity
{
    public function __construct(private PasswordValue $passwordHash, private StringValue $authKey, private ?StringValue $emailConfirmToken, private ?\DateTime $lastLogin)
    {
    }

    public function getAuthKey(): string
    {
        return $this->authKey->getValue();
    }

    public function getEmailConfirmToken(): ?string
    {
        return $this->emailConfirmToken?->getValue();
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash->getValue();
    }

    public function getLastLogin(): ?\DateTime
    {
        return $this->lastLogin;
    }
}