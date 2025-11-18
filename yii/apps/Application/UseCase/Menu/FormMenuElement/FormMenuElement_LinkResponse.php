<?php

namespace app\apps\Application\UseCase\Menu\FormMenuElement;

class FormMenuElement_LinkResponse extends FormMenuElementResponse
{
    public function __construct(public array $menuElementEntities)
    {
    }
}