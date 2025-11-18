<?php

namespace app\apps\Application\UseCase\Menu\FormMenuElement;

use app\apps\Domain\Entity\Filter\CatalogFilterEntity;
use app\apps\Domain\Entity\MenuElementEntity;

class FormMenuElement_CatalogFilterResponse extends FormMenuElementResponse
{
    /**
     * @param MenuElementEntity[] $menuElementEntities
     * @param CatalogFilterEntity[] $catalogFilterEntities
     */
    public function __construct(public array $menuElementEntities, public array $catalogFilterEntities)
    {
    }
}