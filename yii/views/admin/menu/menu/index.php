<?php

/** @var \yii\web\View $this */
/** @var string $tree */
/** @var string $inputName */

/** @var int $type */

use yii\helpers\Json;

$treeJson = Json::encode($tree);

\app\assets\FancyTreeAsset::register($this);

?>

    <div class="kv-panel-before">
        <div class="btn-toolbar kv-grid-toolbar toolbar-container pull-right">
            <?php echo \yii\helpers\Html::a('Новый элемент меню', ['create'], ['class' => 'btn btn-success']) ?>
        </div>
        <div class="clearfix"></div>
    </div>

<?php if (!empty($tree)) { ?>
    <div class="select-category-widget">
        <div class="select-category-widget--results">
            <label class="btn-xs btn-info">
                Список меню элементов
            </label>
        </div>
        <div id="view-category-tree">
            <div id="tree_container"></div>
        </div>
    </div>
<?php } ?>
<?php

/** @noinspection CssUnusedSymbol */
$this->registerCss(<<<css
    #tree_container {
        border: 1px dotted gray;
    }
    
        .select-category-widget {
        margin-top:20px;
    }

    .select-category-widget--results {
        margin-top:20px;
    }
css
);

/** @noinspection JSUnresolvedFunction */
/** @noinspection JSUnusedAssignment */
/** @noinspection JSUndeclaredVariable */
/** @noinspection JSUnresolvedVariable */
$this->registerJs(<<<js

    $(function() {
        var data = $treeJson;
        
        $("#tree_container").fancytree({
            checkbox: false,
            source:data,
            activate: function(event, data) {
                location.href = data.node.data.href;
            }
        });
    });
js
);
