<?php

namespace app\apps\Application;

use app\apps\Domain\Entity\UserEntity;
use yii\web\IdentityInterface;

interface AuthIdentityInterface extends IdentityInterface
{
    public function setUserEntity(UserEntity $userEntity): void;
}