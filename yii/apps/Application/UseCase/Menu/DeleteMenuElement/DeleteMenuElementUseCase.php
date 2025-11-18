<?php

namespace app\apps\Application\UseCase\Menu\DeleteMenuElement;

use app\apps\Domain\Repository\MenuRepositoryInterface;

class DeleteMenuElementUseCase
{
    public function __construct(
        private MenuRepositoryInterface $menuRepository
    )
    {
    }

    public function __invoke(DeleteMenuElementRequest $request): void
    {
        $menuElementEntity = $this->menuRepository->findMenuElementById($request->id);
        $this->menuRepository->delete($menuElementEntity);
    }
}