<?php

use yii\web\View;

/* @var $this View */
/* @var $content string */

\app\assets\AppAsset::register($this);

\dmstr\web\AdminLteAsset::register($this);

$currentUser = Yii::$app->user->identity;

?>

<?php $this->beginPage() ?>

    <!DOCTYPE html>
    <html lang="<?= Yii::$app->language ?>">

    <?= $this->render('head'); ?>

    <body class="hold-transition skin-blue sidebar-mini">

    <?php $this->beginBody() ?>

    <div class="wrapper">

        <?php

        echo $this->render('header', [
            'user' => $currentUser
        ]);

        if (!is_null($currentUser)) {
            echo $this->render('sidebar', [
                'user' => $currentUser
            ]);
        }

        echo $this->render('content', [
            'content' => $content,
        ]);

        echo $this->render('footer');

        ?>

    </div>

    <?php $this->endBody() ?>
    </body>
    </html>

<?php $this->endPage() ?>