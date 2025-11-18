<?php

namespace app\apps\Application\Gateway\Menu;

use app\apps\Domain\ValueObject\UrlValue;

class MenuGateway_LinkResponse extends MenuGatewayResponse
{
    public function __construct(
        public UrlValue $url,
    )
    {
    }
}