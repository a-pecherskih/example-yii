<?php

use yii\helpers\Html;

/* @var $content string */
/* @var $user \yii\web\User */

?>

<header class="main-header">

    <?= Html::a('<span class="logo-mini">APP</span><span class="logo-lg">' . Yii::$app->name . '</span>', Yii::$app->homeUrl, ['class' => 'logo']) ?>

    <nav class="navbar navbar-static-top" role="navigation">

        <?php if ($user): ?>
            <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                <i class="fa fa-solid fa-bars"></i>
            </a>
        <?php endif ?>

        <div class="navbar-custom-menu">

            <ul class="nav navbar-nav">

                <!-- User Account: style can be found in dropdown.less -->
                <li class="dropdown user user-menu">
                    <?php if ($user): ?>
                        <ul class="dropdown-menu">
                            <!-- Menu Footer-->
                            <li class="user-footer">
                                <div class="pull-left">
                                    <?= Html::a('Профиль', ['profile/edit'], ['class' => 'btn btn-default btn-flat']) ?>
                                </div>
                                <div class="pull-right">
                                    <?= Html::a(
                                        'Выход',
                                        ['/admin/logout'],
                                        ['data-method' => 'post', 'class' => 'btn btn-default btn-flat']
                                    ) ?>
                                </div>
                            </li>
                        </ul>

                    <?php else: ?>
                        <?php echo Html::a('Войти', ['/admin/'], ['class' => 'btn skin-blue btn-flat']) ?>
                    <?php endif ?>
                </li>
            </ul>
        </div>
    </nav>
</header>
