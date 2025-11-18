<?php

namespace app\apps\Application\UseCase\Menu\FormMenuElement;

class FormMenuElement_PropertyListResponse extends FormMenuElementResponse
{
    public function __construct(public array $menuElementEntities, public array $categoryEntities, public array $propertyEntities)
    {
    }
}