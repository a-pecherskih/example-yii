<?php

namespace app\exceptions;

class WrongEmailException extends \Exception
{
    public function __construct(string $message = '', int $code = 400)
    {
        parent::__construct($message, $code);
        $this->message = "$message";
        $this->code = $code;
    }
}