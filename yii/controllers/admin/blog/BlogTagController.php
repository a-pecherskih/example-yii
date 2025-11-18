<?php

namespace app\controllers\admin\blog;

use app\apps\Application\UseCase\Blog\BlogTag\BlogTagForm\BlogTagFormRequest;
use app\apps\Application\UseCase\Blog\BlogTag\BlogTagForm\BlogTagFormUseCase;
use app\apps\Application\UseCase\Blog\BlogTag\CreateBlogTag\CreateBlogTagRequest;
use app\apps\Application\UseCase\Blog\BlogTag\CreateBlogTag\CreateBlogTagUseCase;
use app\apps\Application\UseCase\Blog\BlogTag\DeleteBlogTag\DeleteBlogTagRequest;
use app\apps\Application\UseCase\Blog\BlogTag\DeleteBlogTag\DeleteBlogTagUseCase;
use app\apps\Application\UseCase\Blog\BlogTag\UpdateBlogTag\UpdateBlogTagRequest;
use app\apps\Application\UseCase\Blog\BlogTag\UpdateBlogTag\UpdateBlogTagUseCase;
use app\apps\Infrastructure\View\Form\Blog\BlogTagForm;
use app\apps\Infrastructure\View\SearchModel\Blog\BlogTagSearchModel;
use yii\db\IntegrityException;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;

class BlogTagController extends Controller
{
    public function __construct(
        $id,
        $module,
        private BlogTagFormUseCase $blogCategoryFormUseCase,
        private CreateBlogTagUseCase $createBlogTagUseCase,
        private UpdateBlogTagUseCase $updateBlogTagUseCase,
        private DeleteBlogTagUseCase $deleteBlogTagUseCase,
        $config = []
    )
    {
        parent::__construct($id, $module, $config);
    }


    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'create', 'update', 'delete'],
                        'roles' => ['@']
                    ],
                ]
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new BlogTagSearchModel();

        return $this->render('index', ['searchModel' => $searchModel]);
    }


    public function actionCreate()
    {
        $form = new BlogTagForm();

        if ($form->load(\Yii::$app->request->post()) && $form->validate()) {
            $success = $this->store($form);

            if ($success) {
                \Yii::$app->session->setFlash('success', 'Тег успешно создана!');

                if (\Yii::$app->request->isAjax) {
                    \Yii::$app->response->format = Response::FORMAT_JSON;
                    return [
                        'success' => true
                    ];
                } else {
                    return $this->redirect('/admin/blog/blog-tag');
                }
            }

            if ($success && \Yii::$app->request->isAjax) {
                \Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true
                ];
            }

        }

        return $this->returnView($form);
    }

    public function actionUpdate($id)
    {
        $formResponse = ($this->blogCategoryFormUseCase)(new BlogTagFormRequest($id));

        $form = new BlogTagForm($formResponse->blogTagEntity);

        if ($form->load(\Yii::$app->request->post()) && $form->validate()) {
            $success = $this->update($id, $form);

            if ($success) {
                \Yii::$app->session->setFlash('success', 'Тег успешно обновлен!');

                if (\Yii::$app->request->isAjax) {
                    \Yii::$app->response->format = Response::FORMAT_JSON;
                    return [
                        'success' => true
                    ];
                } else {
                    return $this->redirect('/admin/blog/blog-tag');
                }
            }

            if ($success && \Yii::$app->request->isAjax) {
                \Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true
                ];
            }

        }

        return $this->returnView($form);
    }

    public function actionDelete($id)
    {
        ($this->deleteBlogTagUseCase)(new DeleteBlogTagRequest($id));

        \Yii::$app->session->setFlash('success', 'Тег с ID ' . $id . ' успешно удалена');

        if (\Yii::$app->request->isAjax) {
            \Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true
            ];
        }

        return $this->redirect('/admin/blog/blog-tag');
    }

    private function store(BlogTagForm $form): bool
    {
        try {
            $createRequest = new CreateBlogTagRequest(
                $form->name,
                $form->slug,
            );

            ($this->createBlogTagUseCase)($createRequest);

        } catch (IntegrityException $e) {
            $form->addError('slug', 'Тег существует');
            return false;
        } catch (\Exception $e) {
            $form->addError('name', 'Проверьте правильность введенных данных ' . $e->getMessage());
            return false;
        }

        return true;
    }

    private function update(int $id, BlogTagForm $form)
    {
        try {

            $updateRequest = new UpdateBlogTagRequest(
                $id,
                $form->name,
                $form->slug,
            );

            ($this->updateBlogTagUseCase)($updateRequest);
        } catch (IntegrityException $e) {
            $form->addError('slug', 'Тег существует');
            return false;
        } catch (\Exception $e) {
            $form->addError('name', 'Проверьте правильность введенных данных ' . $e->getMessage());
            return false;
        }

        return true;
    }

    private function returnView(BlogTagForm $form)
    {
        if (\Yii::$app->request->isAjax) {
            return $this->renderAjax('form', [
                'model' => $form,
            ]);
        } else {
            return $this->render('form', [
                'model' => $form,
            ]);
        }
    }
}