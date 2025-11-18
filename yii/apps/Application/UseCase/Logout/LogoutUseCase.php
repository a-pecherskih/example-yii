<?php

namespace app\apps\Application\UseCase\Logout;

use app\apps\Application\Gateway\Auth\AuthGatewayInterface;

class LogoutUseCase
{
    public function __construct(private AuthGatewayInterface $authGateway)
    {
    }

    public function __invoke()
    {
        $this->authGateway->logout();
    }
}