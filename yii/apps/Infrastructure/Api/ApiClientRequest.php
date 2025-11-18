<?php

namespace app\apps\Infrastructure\Api;

use app\apps\Domain\ValueObject\EmailValue;
use app\apps\Domain\ValueObject\StringValue;
use GuzzleHttp\Client;

class ApiClientRequest
{
    public function __construct(
        public StringValue  $name,
        public StringValue  $phone,
        public EmailValue   $email,
        public ?StringValue $formName,
        public StringValue  $message,
    )
    {
    }
}