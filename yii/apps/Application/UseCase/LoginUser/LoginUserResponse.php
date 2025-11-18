<?php

namespace app\apps\Application\UseCase\LoginUser;

class LoginUserResponse
{
    public function __construct(public bool $successLogin)
    {
    }
}