<?php

namespace app\apps\Application\UseCase\Menu\FormMenuElement;

class FormMenuElement_CategoryResponse extends FormMenuElementResponse
{
    public function __construct(public array $categoryEntities)
    {
    }
}