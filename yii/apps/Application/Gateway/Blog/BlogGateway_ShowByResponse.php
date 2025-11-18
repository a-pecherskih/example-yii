<?php

namespace app\apps\Application\Gateway\Blog;

use app\apps\Domain\ValueObject\StringValue;

class BlogGateway_ShowByResponse
{
    public function __construct(public StringValue $name, public int $value, public bool $active)
    {
    }
}