<?php

namespace app\apps\Application\Gateway\Blog;

use app\apps\Domain\ValueObject\StringValue;
use app\apps\Domain\ValueObject\UrlValue;

class BlogGateway_CategoryResponse
{
    public function __construct(public StringValue $name, public StringValue $slug, public UrlValue $url)
    {
    }
}