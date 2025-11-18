<?php

namespace app\apps\Infrastructure\Database\Repository;

use app\apps\Domain\Entity\UserEntity;
use app\apps\Domain\Factory\UserFactoryInterface;
use app\apps\Domain\Repository\UserRepositoryInterface;
use app\apps\Domain\ValueObject\EmailValue;
use app\apps\Infrastructure\Database\Models\UserRecord;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(private UserFactoryInterface $userFactory)
    {
    }

    public function create(UserEntity $userEntity, ?int $oldId = null): void
    {
        $userRecord = new UserRecord();
        $userRecord->username = $userEntity->getUsername();
        $userRecord->email = $userEntity->getEmail();
        $userRecord->surname = $userEntity->getFullname()->getSurname();
        $userRecord->first_name = $userEntity->getFullname()->getFirstName();
        $userRecord->middle_name = $userEntity->getFullname()->getMiddleName();
        $userRecord->phone = $userEntity->getPhone();

        $userRecord->password_hash = $userEntity->getAuthEntity()->getPasswordHash();
        $userRecord->auth_key = $userEntity->getAuthEntity()->getAuthKey();
        $userRecord->email_confirm_token = $userEntity->getAuthEntity()->getEmailConfirmToken();
        $userRecord->last_login = $userEntity->getAuthEntity()->getLastLogin()->format('Y-m-d H:i:s');

        $userRecord->created_at = $userEntity->getCreatedAt()->format('Y-m-d H:i:s');
        $userRecord->updated_at = $userEntity->getUpdatedAt()->format('Y-m-d H:i:s');

        if (!is_null($oldId)) {
            $userRecord->id = $oldId;
        }

        $userRecord->save();

        $this->setIdToEntityFromModel($userEntity, $userRecord);
    }

    public function findByEmail(EmailValue $email): ?UserEntity
    {
        $userRecord = UserRecord::find()
            ->orWhere(['or',
                ['username' => $email->getValue()],
                ['email' => $email->getValue()]
            ])
            ->one();

        if (is_null($userRecord)) return null;

        return $this->createEntityFromRecord($userRecord);
    }


    public function find(int $id): ?UserEntity
    {
        $userRecord = UserRecord::findOne($id);

        if (is_null($userRecord)) return null;

        return $this->createEntityFromRecord($userRecord);
    }

    public function updateLastLogin(UserEntity $userEntity): void
    {
        $updatedAt = date('Y-m-d H:i:s');

        $userRecord = UserRecord::find()->where(['id' => $userEntity->getId()])->one();
        $userRecord->last_login = $updatedAt;
        $userRecord->save();
    }

    private function createEntityFromRecord(UserRecord $userRecord): UserEntity
    {
        $userEntity = $this->userFactory->create(
            $userRecord->username,
            $userRecord->email,
            $userRecord->phone,
            $userRecord->surname,
            $userRecord->first_name,
            $userRecord->middle_name,
            $userRecord->created_at,
            $userRecord->updated_at
        );

        $this->setIdToEntityFromModel($userEntity, $userRecord);

        $authEntity = $this->userFactory->createAuth($userRecord->password_hash, $userRecord->auth_key, $userRecord->email_confirm_token, $userRecord->last_login);
        $userEntity->setAuthEntity($authEntity);

        return $userEntity;
    }
}