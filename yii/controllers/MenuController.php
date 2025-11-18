<?php

namespace app\controllers;

use app\apps\Application\UseCase\Menu\GetMenuComposite\MenuListUseCase;
use yii\web\Controller;

class MenuController extends Controller
{
    public function __construct(
        $id,
        $module,
        private MenuListUseCase $useCase,
        $config = []
    )
    {
        parent::__construct($id, $module, $config);

        $this->enableCsrfValidation = false;
    }

    public function behaviors()
    {
        return [
            'corsFilter' => [
                'class' => \yii\filters\Cors::class,
            ],
        ];
    }

    public function actionIndex()
    {
        $response = ($this->useCase)();
        return $this->asJson($response);
    }
}
