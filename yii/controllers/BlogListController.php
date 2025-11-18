<?php

namespace app\controllers;

use app\apps\Application\UseCase\Blog\GetBlogListWithFilter\GetBlogListWithFilterRequest;
use app\apps\Application\UseCase\Blog\GetBlogListWithFilter\GetBlogListWithFilterUseCase;
use app\controllers\requests\BlogHttpRequest;
use yii\web\Controller;

class BlogListController extends Controller
{
    public function __construct(
        $id,
        $module,
        private GetBlogListWithFilterUseCase $useCase,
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
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'index' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $validation = new BlogHttpRequest();

        if ($validation->load(\Yii::$app->request->post(), '') && !$validation->validate()) {
                return $this->asJson([
                    'success' => false,
                    'errors' => $validation->errors,
                ]);
        }

        $httpRequest = \Yii::$app->request;
        $request = new GetBlogListWithFilterRequest(
            page: $httpRequest->post('page'),
            perPage: $httpRequest->post('perPage'),
            sort: $httpRequest->post('sort'),
            categorySlug: $httpRequest->post('category'),
            tagSlug: $httpRequest->post('tag'),
        );

        $response = ($this->useCase)($request);

        return $this->asJson($response);
    }
}