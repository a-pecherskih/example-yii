<?php

namespace app\apps\Application\UseCase\LoginUser;

class LoginUserRequest
{
    public function __construct(public string $email, public string $password, public bool $rememberMe)
    {
    }
}