<?php

use dmstr\widgets\Menu;
use yii\web\View;

/* @var View $this */

?>
<aside class="main-sidebar">

    <section class="sidebar">

        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-left info">
                <p><?= 'Admin' ?></p>

                <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
        </div>

        <?= Menu::widget(
            [
                'options' => ['class' => 'sidebar-menu tree', 'data-widget' => 'tree'],
                'items' => [
                    [
                        'label' => 'Управление',
                        'options' => ['class' => 'header']
                    ],
                    [
                        'label' => 'Блог',
                        'icon' => 'folder',
                        'items' => [
                            [
                                'label' => 'Посты',
                                'icon' => 'pencil-alt',
                                'url' => ['/admin/blog'],
                                'active' => $this->context->id == 'admin/blog/blog',
                                'visible' => true
                            ],
                            [
                                'label' => 'Категории постов',
                                'icon' => 'list',
                                'url' => ['/admin/blog-category'],
                                'active' => $this->context->id == 'admin/blog/blog-category',
                                'visible' => true
                            ],
                            [
                                'label' => 'Теги постов',
                                'icon' => 'tag',
                                'url' => ['/admin/blog-tag'],
                                'active' => $this->context->id == 'admin/blog/blog-tag',
                                'visible' => true
                            ],
                        ]
                    ],
                    [
                        'label' => 'Меню',
                        'icon' => 'folder',
                        'items' => [
                            [
                                'label' => 'Меню',
                                'icon' => 'pencil-alt',
                                'url' => ['/admin/menu'],
                                'active' => $this->context->id == 'admin/menu/menu',
                                'visible' => true
                            ],
                        ]
                    ],
                ],
            ]
        ) ?>

    </section>

</aside>
