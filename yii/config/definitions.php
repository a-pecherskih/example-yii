<?php


return [

    \app\apps\Domain\Repository\MenuRepositoryInterface::class => \app\apps\Infrastructure\Database\Repository\MenuRepository::class,
    \app\apps\Domain\Repository\Blog\BlogRepositoryInterface::class => \app\apps\Infrastructure\Database\Repository\Blog\BlogRepository::class,
    \app\apps\Domain\Repository\Blog\BlogCategoryRepositoryInterface::class => \app\apps\Infrastructure\Database\Repository\Blog\BlogCategoryRepository::class,
    \app\apps\Domain\Repository\Blog\BlogTagRepositoryInterface::class => \app\apps\Infrastructure\Database\Repository\Blog\BlogTagRepository::class,


    \app\apps\Domain\Factory\UserFactoryInterface::class => \app\apps\Infrastructure\Factory\CommonUserFactory::class,
    \app\apps\Domain\Factory\BlogFactoryInterface::class => \app\apps\Infrastructure\Factory\BlogFactory::class,


    \app\apps\Application\Gateway\Menu\MenuGatewayInterface::class => \app\apps\Infrastructure\Gateway\Menu\MenuGateway::class,
    \app\apps\Domain\Seeder\MenuSeederInterface::class => \app\apps\Infrastructure\Seeder\CommonMenuSeeder::class,
    \app\apps\Application\AuthIdentityInterface::class => \app\apps\Infrastructure\Auth\IdentityUser::class,
    \app\apps\Application\Gateway\Blog\BlogGatewayInterface::class => \app\apps\Infrastructure\Gateway\BlogGateway::class,
];
