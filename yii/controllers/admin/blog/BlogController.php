<?php

namespace app\controllers\admin\blog;

use app\apps\Application\UseCase\Blog\Blog\BlogForm\BlogFormRequest;
use app\apps\Application\UseCase\Blog\Blog\BlogForm\BlogFormUseCase;
use app\apps\Application\UseCase\Blog\Blog\CreateBlog\CreateBlogRequest;
use app\apps\Application\UseCase\Blog\Blog\CreateBlog\CreateBlogUseCase;
use app\apps\Application\UseCase\Blog\Blog\DeleteBlog\DeleteBlogRequest;
use app\apps\Application\UseCase\Blog\Blog\DeleteBlog\DeleteBlogUseCase;
use app\apps\Application\UseCase\Blog\Blog\UpdateBlog\UpdateBlogRequest;
use app\apps\Application\UseCase\Blog\Blog\UpdateBlog\UpdateBlogUseCase;
use app\apps\Infrastructure\View\Form\Blog\BlogForm;
use app\apps\Infrastructure\View\SearchModel\Blog\BlogSearchModel;
use yii\db\IntegrityException;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;

class BlogController extends Controller
{
    public function __construct(
        $id,
        $module,
        private BlogFormUseCase $blogFormUseCase,
        private CreateBlogUseCase $createBlogUseCase,
        private UpdateBlogUseCase $updateBlogUseCase,
        private DeleteBlogUseCase $deleteBlogUseCase,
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
        $searchModel = new BlogSearchModel();

        return $this->render('index', ['searchModel' => $searchModel]);
    }

    public function actionCreate()
    {
        $formResponse = ($this->blogFormUseCase)(new BlogFormRequest());

        $form = new BlogForm($formResponse->blogCategoryEntities, $formResponse->blogTagEntities, $formResponse->blogEntity);

        if ($form->load(\Yii::$app->request->post()) && $form->validate()) {
            $success = $this->store($form);

            if ($success) {
                \Yii::$app->session->setFlash('success', 'Пост успешно создана!');

                if (\Yii::$app->request->isAjax) {
                    \Yii::$app->response->format = Response::FORMAT_JSON;
                    return [
                        'success' => true
                    ];
                } else {
                    return $this->redirect('/admin/blog');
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
        $formResponse = ($this->blogFormUseCase)(new BlogFormRequest($id));

        $form = new BlogForm($formResponse->blogCategoryEntities, $formResponse->blogTagEntities, $formResponse->blogEntity);

        if ($form->load(\Yii::$app->request->post()) && $form->validate()) {
            $success = $this->update($id, $form);

            if ($success) {
                \Yii::$app->session->setFlash('success', 'Пост успешно обновлен!');

                if (\Yii::$app->request->isAjax) {
                    \Yii::$app->response->format = Response::FORMAT_JSON;
                    return [
                        'success' => true
                    ];
                } else {
                    return $this->redirect('/admin/blog');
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
        ($this->deleteBlogUseCase)(new DeleteBlogRequest($id));

        \Yii::$app->session->setFlash('success', 'Пост с ID ' . $id . ' успешно удалена');

        if (\Yii::$app->request->isAjax) {
            \Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true
            ];
        }

        return $this->redirect('/admin/blog');
    }

    private function store(BlogForm $form): bool
    {
        try {
            $createRequest = new CreateBlogRequest(
                slug: $form->slug,
                name: $form->name,
                previewText: $form->preview_text,
                detailText: $form->detail_text,
                isActive: $form->is_active,
                isArchive: $form->is_archive,
                isEvent: $form->is_event,
                eventFrom: $form->event_from,
                eventTo: $form->event_to,
                sort: $form->sort,
                createdAt: $form->created_at,
                categoryIds: $form->categories,
                tagIds: $form->tags,
            );

            ($this->createBlogUseCase)($createRequest);

        } catch (IntegrityException $e) {
            $form->addError('slug', 'Пост существует');
            return false;
        } catch (\Exception $e) {
            $form->addError('name', 'Проверьте правильность введенных данных ' . $e->getMessage());
            return false;
        }

        return true;
    }

    private function update(int $id, BlogForm $form)
    {
        try {

            $updateRequest = new UpdateBlogRequest(
                $id,
                slug: $form->slug,
                name: $form->name,
                previewText: $form->preview_text,
                detailText: $form->detail_text,
                isActive: $form->is_active,
                isArchive: $form->is_archive,
                isEvent: $form->is_event,
                eventFrom: $form->event_from,
                eventTo: $form->event_to,
                sort: $form->sort,
                createdAt: $form->created_at,
                categoryIds: $form->categories,
                tagIds: $form->tags,
            );

            ($this->updateBlogUseCase)($updateRequest);
        } catch (IntegrityException $e) {
            $form->addError('slug', 'Пост существует');
            return false;
        } catch (\Exception $e) {
            $form->addError('name', 'Проверьте правильность введенных данных ' . $e->getMessage());
            return false;
        }

        return true;
    }

    private function returnView(BlogForm $form)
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