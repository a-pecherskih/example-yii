<?php

namespace app\apps\Application\UseCase\Seed;

use app\apps\Domain\Seeder\MenuSeederInterface;

class MenuSeedUseCase
{
    public function __construct(private MenuSeederInterface $menuSeeder)
    {
    }

    public function __invoke()
    {
        $this->menuSeeder->seed();
    }
}