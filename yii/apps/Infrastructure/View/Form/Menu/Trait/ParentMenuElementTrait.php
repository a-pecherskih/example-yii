<?php

namespace app\apps\Infrastructure\View\Form\Menu\Trait;

trait ParentMenuElementTrait
{
    public function getMenuElements(): array
    {
        $result = [];

        foreach ($this->menuElements as $menuElementEntity) {
            $result[$menuElementEntity->getBaseElementId()] = $menuElementEntity->getName() . ' (' . $menuElementEntity->getBaseElementId() . ')';
        }

        return $result;
    }
}