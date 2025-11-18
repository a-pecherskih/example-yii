<?php

namespace app\apps\Application\Gateway\Menu;

use app\apps\Domain\ValueObject\StringValue;
use app\apps\Domain\ValueObject\UrlValue;

class MenuGateway_PopularBrandResponse extends MenuGatewayResponse
{
    public function __construct(
        public StringValue $name,
        public UrlValue    $urlValue,
        public UrlValue    $imageUrl,
    )
    {
    }
}