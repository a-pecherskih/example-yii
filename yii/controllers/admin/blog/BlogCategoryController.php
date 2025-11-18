<?php

namespace app\controllers\admin\blog;

use app\apps\Application\UseCase\Blog\BlogCategory\BlogCategoryForm\BlogCategoryFormRequest;
use app\apps\Application\UseCase\Blog\BlogCategory\BlogCategoryForm\BlogCategoryFormUseCase;
use app\apps\Application\UseCase\Blog\BlogCategory\CreateBlogCategory\CreateBlogCategoryRequest;
use app\apps\Application\UseCase\Blog\BlogCategory\CreateBlogCategory\CreateBlogCategoryUseCase;
use app\apps\Application\UseCase\Blog\BlogCategory\DeleteBlogCategory\DeleteBlogCategoryRequest;
use app\apps\Application\UseCase\Blog\BlogCategory\DeleteBlogCategory\DeleteBlogCategoryUseCase;
use app\apps\Application\UseCase\Blog\BlogCategory\UpdateBlogCategory\UpdateBlogCategoryRequest;
use app\apps\Application\UseCase\Blog\BlogCategory\UpdateBlogCategory\UpdateBlogCategoryUseCase;
use app\apps\Infrastructure\View\Form\Blog\BlogCategoryForm;
use app\apps\Infrastructure\View\SearchModel\Blog\BlogCategorySearchModel;
use yii\db\IntegrityException;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;

class BlogCategoryController extends Controller
{
    public function __construct(
        $id,
        $module,
        private BlogCategoryFormUseCase $blogCategoryFormUseCase,
        private CreateBlogCategoryUseCase $createBlogCategoryUseCase,
        private UpdateBlogCategoryUseCase $updateBlogCategoryUseCase,
        private DeleteBlogCategoryUseCase $deleteBlogCategoryUseCase,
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
        $searchModel = new BlogCategorySearchModel();

        return $this->render('index', ['searchModel' => $searchModel]);
    }

    public function actionCreate()
    {
        $form = new BlogCategoryForm();

        if ($form->load(\Yii::$app->request->post()) && $form->validate()) {
            $success = $this->store($form);

            if ($success) {
                \Yii::$app->session->setFlash('success', 'Категория успешно создана!');

                if (\Yii::$app->request->isAjax) {
                    \Yii::$app->response->format = Response::FORMAT_JSON;
                    return [
                        'success' => true
                    ];
                } else {
                    return $this->redirect('/admin/blog/blog-category');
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
        $formResponse = ($this->blogCategoryFormUseCase)(new BlogCategoryFormRequest($id));

        $form = new BlogCategoryForm($formResponse->blogCategoryEntity);

        if ($form->load(\Yii::$app->request->post()) && $form->validate()) {
            $success = $this->update($id, $form);

            if ($success) {
                \Yii::$app->session->setFlash('success', 'Категория успешно обновлена!');

                if (\Yii::$app->request->isAjax) {
                    \Yii::$app->response->format = Response::FORMAT_JSON;
                    return [
                        'success' => true
                    ];
                } else {
                    return $this->redirect('/admin/blog/blog-category');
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
        ($this->deleteBlogCategoryUseCase)(new DeleteBlogCategoryRequest($id));

        \Yii::$app->session->setFlash('success', 'Категория с ID ' . $id . ' успешно удалена');

        if (\Yii::$app->request->isAjax) {
            \Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true
            ];
        }

        return $this->redirect('/admin/blog/blog-category');
    }

    private function store(BlogCategoryForm $form): bool
    {
        try {
            $createRequest = new CreateBlogCategoryRequest(
                $form->name,
                $form->slug,
                $form->is_active,
            );

            ($this->createBlogCategoryUseCase)($createRequest);

        } catch (IntegrityException $e) {
            $form->addError('slug', 'Категория существует');
            return false;
        } catch (\Exception $e) {
            $form->addError('name', 'Проверьте правильность введенных данных ' . $e->getMessage());
            return false;
        }

        return true;
    }

    private function update(int $id, BlogCategoryForm $form)
    {
        try {

            $updateRequest = new UpdateBlogCategoryRequest(
                $id,
                $form->name,
                $form->slug,
                $form->is_active,
            );

            ($this->updateBlogCategoryUseCase)($updateRequest);
        } catch (IntegrityException $e) {
            $form->addError('slug', 'Категория существует');
            return false;
        } catch (\Exception $e) {
            $form->addError('name', 'Проверьте правильность введенных данных ' . $e->getMessage());
            return false;
        }

        return true;
    }

    private function returnView(BlogCategoryForm $form)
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