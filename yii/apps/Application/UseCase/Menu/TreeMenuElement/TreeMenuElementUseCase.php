<?php

namespace app\apps\Application\UseCase\Menu\TreeMenuElement;

use app\apps\Domain\Repository\MenuRepositoryInterface;
use app\apps\Domain\ValueObject\StringValue;

class TreeMenuElementUseCase
{
    public function __construct(private MenuRepositoryInterface $menuRepository)
    {

    }

    public function __invoke()
    {
        $menuElementEntities = $this->menuRepository->getAllMenuElements();

        $result = [];

        foreach ($menuElementEntities as $menuElementEntity) {
            $result[] = new TreeMenuElementResponse(
                id: $menuElementEntity->getBaseElementId(),
                parentId: $menuElementEntity->getParentElementId(),
                title: new StringValue($menuElementEntity->getName()),
            );
        }

        return $result;
    }
}