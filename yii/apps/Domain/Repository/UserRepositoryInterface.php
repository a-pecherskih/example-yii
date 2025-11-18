<?php

namespace app\apps\Domain\Repository;

use app\apps\Domain\Entity\UserEntity;
use app\apps\Domain\ValueObject\EmailValue;

interface UserRepositoryInterface
{
    public function create(UserEntity $userEntity, ?int $oldId = null): void;
    public function findByEmail(EmailValue $email): ?UserEntity;
    public function find(int $id): ?UserEntity;
    public function updateLastLogin(UserEntity $userEntity): void;
}