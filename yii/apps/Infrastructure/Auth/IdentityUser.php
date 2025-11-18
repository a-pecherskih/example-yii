<?php

namespace app\apps\Infrastructure\Auth;

use app\apps\Application\AuthIdentityInterface;
use app\apps\Domain\Entity\UserEntity;
use app\apps\Domain\Repository\UserRepositoryInterface;
use yii\web\IdentityInterface;

/**
 * Class Identity
 * @package common\auth
 */
class IdentityUser implements AuthIdentityInterface
{
    private ?UserEntity $userEntity = null;

    public function setUserEntity(UserEntity $userEntity): void
    {
        $this->userEntity = $userEntity;
    }

    public static function findIdentity($id): IdentityInterface
    {
        $repository = \Yii::$container->get(UserRepositoryInterface::class);
        $userEntity = $repository->find($id);
        $identity = \Yii::$container->get(AuthIdentityInterface::class);
        $identity->setUserEntity($userEntity);

        return $identity;
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        // TODO: Implement findIdentityByAccessToken() method.
    }

    public function getId(): int
    {
        return $this->userEntity->getId();
    }

    public function getAuthKey(): string
    {
        return $this->userEntity->getAuthEntity()->getAuthKey();
    }

    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }
}