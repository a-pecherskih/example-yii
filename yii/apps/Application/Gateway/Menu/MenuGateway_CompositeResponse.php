<?php

namespace app\apps\Application\Gateway\Menu;

use app\apps\Domain\ValueObject\StringValue;
use app\apps\Domain\ValueObject\UrlValue;

class MenuGateway_CompositeResponse extends MenuGatewayResponse
{
    public function __construct(
        public array        $children,
        public ?UrlValue    $allUrl = null,
        public ?StringValue $allName = null,
    )
    {
    }
}