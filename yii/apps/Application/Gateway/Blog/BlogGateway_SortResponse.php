<?php

namespace app\apps\Application\Gateway\Blog;

use app\apps\Domain\ValueObject\StringValue;

class BlogGateway_SortResponse
{
    public function __construct(public StringValue $name, public StringValue $value, public bool $active)
    {
    }
}