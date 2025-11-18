<?php

/** @var string $content */

use app\widgets\Alert;

?>

<div class="content-wrapper" style="">
    <section class="content-header">
        <h1>Админ-панель</h1>
    </section>

    <section class="content">
        <?= Alert::widget() ?>

        <?= $content ?>
    </section>
</div>
