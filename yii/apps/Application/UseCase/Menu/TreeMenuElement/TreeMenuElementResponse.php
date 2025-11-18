<?php

namespace app\apps\Application\UseCase\Menu\TreeMenuElement;

use app\apps\Domain\ValueObject\StringValue;

class TreeMenuElementResponse
{
    /**
     * @param int $id
     * @param int|null $parentId
     * @param StringValue $title
     */
    public function __construct(
        public int         $id,
        public ?int        $parentId,
        public StringValue $title,
    )
    {
    }
}