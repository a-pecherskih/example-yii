<?php

namespace app\apps\Application\UseCase\LoginUser;

use app\apps\Application\Gateway\Auth\AuthGatewayInterface;
use app\apps\Application\Gateway\Auth\AuthGatewayLoginRequest;
use app\apps\Domain\Repository\UserRepositoryInterface;
use app\apps\Domain\ValueObject\EmailValue;
use app\apps\Domain\ValueObject\PasswordValue;
use yii\web\NotFoundHttpException;

class LoginUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private AuthGatewayInterface    $authGateway
    )
    {
    }

    public function __invoke(LoginUserRequest $request): LoginUserResponse
    {
        $userEntity = $this->userRepository->findByEmail(new EmailValue($request->email));

        if (is_null($userEntity)) {
            throw new NotFoundHttpException('User not found');
        }

        $gatewayRequest = new AuthGatewayLoginRequest($userEntity, new PasswordValue($request->password), $request->rememberMe);
        $gatewayResponse = $this->authGateway->login($gatewayRequest);

        $this->userRepository->updateLastLogin($gatewayResponse->userEntity);

        return new LoginUserResponse($gatewayResponse->successLogin);
    }
}