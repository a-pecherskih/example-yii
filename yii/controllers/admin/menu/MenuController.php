<?php

namespace app\controllers\admin\menu;

use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_BrandItemRequest;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_BrandRequest;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_CatalogFilterRequest;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_CategoryRequest;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_GroupRequest;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_LinkRequest;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_PropertyListItemRequest;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_PropertyRequest;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_SeparatorRequest;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElementRequest;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElementResponse;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElementUseCase;
use app\apps\Application\UseCase\Menu\DeleteMenuElement\DeleteMenuElementRequest;
use app\apps\Application\UseCase\Menu\DeleteMenuElement\DeleteMenuElementUseCase;
use app\apps\Application\UseCase\Menu\FormMenuElement\FormMenuElement_BrandRequest;
use app\apps\Application\UseCase\Menu\FormMenuElement\FormMenuElement_BrandResponse;
use app\apps\Application\UseCase\Menu\FormMenuElement\FormMenuElement_CatalogFilterRequest;
use app\apps\Application\UseCase\Menu\FormMenuElement\FormMenuElement_CatalogFilterResponse;
use app\apps\Application\UseCase\Menu\FormMenuElement\FormMenuElement_CategoryRequest;
use app\apps\Application\UseCase\Menu\FormMenuElement\FormMenuElement_CategoryResponse;
use app\apps\Application\UseCase\Menu\FormMenuElement\FormMenuElement_LinkRequest;
use app\apps\Application\UseCase\Menu\FormMenuElement\FormMenuElement_LinkResponse;
use app\apps\Application\UseCase\Menu\FormMenuElement\FormMenuElement_PropertyListRequest;
use app\apps\Application\UseCase\Menu\FormMenuElement\FormMenuElement_PropertyListResponse;
use app\apps\Application\UseCase\Menu\FormMenuElement\FormMenuElementRequest;
use app\apps\Application\UseCase\Menu\FormMenuElement\FormMenuElementUseCase;
use app\apps\Application\UseCase\Menu\TreeMenuElement\TreeMenuElementResponse;
use app\apps\Application\UseCase\Menu\TreeMenuElement\TreeMenuElementUseCase;
use app\apps\Application\UseCase\Menu\UpdateMenuElement\UpdateMenuElement_BrandItemRequest;
use app\apps\Application\UseCase\Menu\UpdateMenuElement\UpdateMenuElement_BrandRequest;
use app\apps\Application\UseCase\Menu\UpdateMenuElement\UpdateMenuElement_CatalogFilterRequest;
use app\apps\Application\UseCase\Menu\UpdateMenuElement\UpdateMenuElement_CategoryRequest;
use app\apps\Application\UseCase\Menu\UpdateMenuElement\UpdateMenuElement_GroupRequest;
use app\apps\Application\UseCase\Menu\UpdateMenuElement\UpdateMenuElement_LinkRequest;
use app\apps\Application\UseCase\Menu\UpdateMenuElement\UpdateMenuElement_PropertyListItemRequest;
use app\apps\Application\UseCase\Menu\UpdateMenuElement\UpdateMenuElement_PropertyRequest;
use app\apps\Application\UseCase\Menu\UpdateMenuElement\UpdateMenuElement_SeparatorRequest;
use app\apps\Application\UseCase\Menu\UpdateMenuElement\UpdateMenuElementRequest;
use app\apps\Application\UseCase\Menu\UpdateMenuElement\UpdateMenuElementUseCase;
use app\apps\Domain\Entity\Menu\MenuBrandEntity;
use app\apps\Domain\Entity\Menu\MenuBrandItemEntity;
use app\apps\Domain\Entity\Menu\MenuCatalogFilterEntity;
use app\apps\Domain\Entity\Menu\MenuCategoryEntity;
use app\apps\Domain\Entity\Menu\MenuGroupEntity;
use app\apps\Domain\Entity\Menu\MenuLinkEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListItemEntity;
use app\apps\Domain\Entity\Menu\MenuSeparatorEntity;
use app\apps\Domain\ValueObject\MenuType;
use app\apps\Infrastructure\View\Form\Menu\MenuBrandForm;
use app\apps\Infrastructure\View\Form\Menu\MenuBrandItemForm;
use app\apps\Infrastructure\View\Form\Menu\MenuCatalogFilterForm;
use app\apps\Infrastructure\View\Form\Menu\MenuCategoryForm;
use app\apps\Infrastructure\View\Form\Menu\MenuForm;
use app\apps\Infrastructure\View\Form\Menu\MenuGroupForm;
use app\apps\Infrastructure\View\Form\Menu\MenuLinkForm;
use app\apps\Infrastructure\View\Form\Menu\MenuPropertyListForm;
use app\apps\Infrastructure\View\Form\Menu\MenuPropertyListItemForm;
use app\apps\Infrastructure\View\Form\Menu\MenuSeparatorForm;
use app\apps\Infrastructure\View\SearchModel\Menu\MenuElementSearchModel;
use yii\db\Exception;
use yii\db\IntegrityException;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;

class MenuController extends Controller
{
    public function __construct(
        $id,
        $module,
        private TreeMenuElementUseCase $treeUseCase,
        private FormMenuElementUseCase $formMenuElementUseCase,
        private CreateMenuElementUseCase $createMenuElementUseCase,
        private UpdateMenuElementUseCase $updateMenuElementUseCase,
        private DeleteMenuElementUseCase $deleteMenuElementUseCase,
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
        $searchModel = new MenuElementSearchModel();

        /** @var TreeMenuElementResponse[] $responses */
        $responses = ($this->treeUseCase)();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'tree' => $this->buildTree($responses),
        ]);
    }

    /**
     * @param TreeMenuElementResponse[] $items
     * @param int|null $parentId
     * @param int $lvl
     * @return array
     */
    private function buildTree(array &$items, ?int $parentId = null): array
    {
        $result = [];

        foreach ($items as $item) {
            if ($item->parentId != $parentId) continue;

            $children = $this->buildTree($items, $item->id);

            $result[] = [
                'id' => $item->id,
                'title' => $item->id . '. ' . $item->title->getValue(),
                'href' => '/admin/menu/' . $item->id,
                'expanded' => true,
                'children' => $children,
            ];

            unset($menuElementRecord);
        }

        return $result;
    }

    /**
     * @throws Exception
     */
    public function actionCreate()
    {
        $form = new MenuForm();
        $typeForm = null;

        if ($form->load(\Yii::$app->request->post()) && $form->validate()) {
            $request = null;

            if ($form->type == MenuType::Category->name) {
                /** @var FormMenuElement_CategoryResponse $formResponse */
                $formResponse = ($this->formMenuElementUseCase)(new FormMenuElement_CategoryRequest());
                $typeForm = new MenuCategoryForm($formResponse->categoryEntities);

                if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                    $request = new CreateMenuElement_CategoryRequest(
                        categoryId: $typeForm->category_id,
                        allName: $typeForm->all_name,
                        link: $typeForm->all_link,
                    );
                }
            } elseif ($form->type == MenuType::PropertyList->name) {
                /** @var FormMenuElement_PropertyListResponse $formResponse */
                $formResponse = ($this->formMenuElementUseCase)(new FormMenuElement_PropertyListRequest());
                $typeForm = new MenuPropertyListForm($formResponse->menuElementEntities, $formResponse->categoryEntities, $formResponse->propertyEntities);

                if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                    $request = new CreateMenuElement_PropertyRequest(
                        categoryId: $typeForm->category_id,
                        propertyId: $typeForm->property_id,
                        useAllItems: $typeForm->use_all_items,
                        listItemIds: $typeForm->list_item_ids,
                    );
                    $request->setParentId($typeForm->parent_id);
                }
            } elseif ($form->type == MenuType::PropertyListItem->name) {
                /** @var FormMenuElement_PropertyListResponse $formResponse */
                $formResponse = ($this->formMenuElementUseCase)(new FormMenuElement_PropertyListRequest());
                $typeForm = new MenuPropertyListItemForm($formResponse->menuElementEntities, $formResponse->categoryEntities, $formResponse->propertyEntities);

                if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                    $request = new CreateMenuElement_PropertyListItemRequest(
                        categoryId: $typeForm->category_id,
                        propertyId: $typeForm->property_id,
                        propertyListItemId: $typeForm->property_list_item_id,
                        image: $typeForm->image,
                    );
                    $request->setParentId($typeForm->parent_id);
                }
            } elseif ($form->type == MenuType::Brand->name) {
                /** @var FormMenuElement_BrandResponse $formResponse */
                $formResponse = ($this->formMenuElementUseCase)(new FormMenuElement_BrandRequest());
                $typeForm = new MenuBrandForm($formResponse->menuElementEntities, $formResponse->categoryEntities, $formResponse->brandEntities);

                if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                    $request = new CreateMenuElement_BrandRequest(
                        categoryId: $typeForm->category_id,
                        useAllItems: $typeForm->use_all_brands,
                        brandItemIds: $typeForm->brand_item_ids,
                    );
                    $request->setParentId($typeForm->parent_id);
                }
            } elseif ($form->type == MenuType::BrandItem->name) {
                /** @var FormMenuElement_BrandResponse $formResponse */
                $formResponse = ($this->formMenuElementUseCase)(new FormMenuElement_BrandRequest());
                $typeForm = new MenuBrandItemForm($formResponse->menuElementEntities, $formResponse->categoryEntities, $formResponse->brandEntities);

                if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                    $request = new CreateMenuElement_BrandItemRequest(
                        categoryId: $typeForm->category_id,
                        brandItemId: $typeForm->brand_id,
                    );
                    $request->setParentId($typeForm->parent_id);
                }
            } elseif ($form->type == MenuType::Link->name) {
                /** @var FormMenuElement_LinkResponse $formResponse */
                $formResponse = ($this->formMenuElementUseCase)(new FormMenuElement_LinkRequest());
                $typeForm = new MenuLinkForm($formResponse->menuElementEntities);

                if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                    $request = new CreateMenuElement_LinkRequest(
                        name: $typeForm->name,
                        link: $typeForm->link,
                    );
                    $request->setParentId($typeForm->parent_id);
                }
            } elseif ($form->type == MenuType::Group->name) {
                /** @var FormMenuElement_LinkResponse $formResponse */
                $formResponse = ($this->formMenuElementUseCase)(new FormMenuElement_LinkRequest());
                $typeForm = new MenuGroupForm($formResponse->menuElementEntities);

                if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                    $request = new CreateMenuElement_GroupRequest(
                        name: $typeForm->name,
                    );
                    $request->setParentId($typeForm->parent_id);
                }
            } elseif ($form->type == MenuType::CatalogFilter->name) {
                /** @var FormMenuElement_CatalogFilterResponse $formResponse */
                $formResponse = ($this->formMenuElementUseCase)(new FormMenuElement_CatalogFilterRequest());
                $typeForm = new MenuCatalogFilterForm($formResponse->menuElementEntities, $formResponse->catalogFilterEntities);

                if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                    $request = new CreateMenuElement_CatalogFilterRequest(
                        name: $typeForm->name,
                        filterId: $typeForm->filter_id,
                        image: $typeForm->image
                    );
                    $request->setParentId($typeForm->parent_id);
                }
            } elseif ($form->type == MenuType::Separator->name) {
                $typeForm = new MenuSeparatorForm();

                if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                    $request = new CreateMenuElement_SeparatorRequest();
                }
            }

            if (!is_null($request)) {
                $request->setSort($form->sort);
                $request->setIsActive($form->active);
                $request->setIcon($form->icon);

                /** @var CreateMenuElementResponse $response */
                $response = $this->store($request, $form);
                return $this->redirect('/admin/menu/' . $response->menuElementEntity->getBaseElementId());
            }
        }

        $form->typeForm = $typeForm;

        return $this->returnView($form);
    }

    public function actionUpdate($id)
    {
        $request = new FormMenuElementRequest($id);
        $formResponse = ($this->formMenuElementUseCase)($request);
        $menuElementEntity = $formResponse->getMenuElement();

        $form = new MenuForm($menuElementEntity);
        $typeForm = null;
        $request = null;

        if ($menuElementEntity instanceof MenuCategoryEntity) {
            $typeForm = new MenuCategoryForm($formResponse->categoryEntities, $menuElementEntity);

            if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                $request = new UpdateMenuElement_CategoryRequest(
                    allName: $typeForm->all_name,
                    allLink: $typeForm->all_link,
                );
            }
        } elseif ($menuElementEntity instanceof MenuPropertyListEntity) {
            $typeForm = new MenuPropertyListForm($formResponse->menuElementEntities, $formResponse->categoryEntities, $formResponse->propertyEntities, $menuElementEntity);

            if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                $request = new UpdateMenuElement_PropertyRequest(
                    useAllItems: $typeForm->use_all_items,
                    listItemIds: $typeForm->list_item_ids,
                );
            }
        } elseif ($menuElementEntity instanceof MenuPropertyListItemEntity) {
            $typeForm = new MenuPropertyListItemForm($formResponse->menuElementEntities, $formResponse->categoryEntities, $formResponse->propertyEntities, $menuElementEntity);

            if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                $request = new UpdateMenuElement_PropertyListItemRequest(
                    image: $typeForm->image,
                );
            }
        } elseif ($menuElementEntity instanceof MenuBrandEntity) {
            $typeForm = new MenuBrandForm($formResponse->menuElementEntities, $formResponse->categoryEntities, $formResponse->brandEntities, $menuElementEntity);

            if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                $request = new UpdateMenuElement_BrandRequest(
                    useAllItems: $typeForm->use_all_brands,
                    brandItemIds: $typeForm->brand_item_ids,
                );
            }
        } elseif ($menuElementEntity instanceof MenuBrandItemEntity) {
            $typeForm = new MenuBrandItemForm($formResponse->menuElementEntities, $formResponse->categoryEntities, $formResponse->brandEntities, $menuElementEntity);

            if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                $request = new UpdateMenuElement_BrandItemRequest($typeForm->brand_id);
            }
        } elseif ($menuElementEntity instanceof MenuLinkEntity) {
            $typeForm = new MenuLinkForm($formResponse->menuElementEntities, $menuElementEntity);

            if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                $request = new UpdateMenuElement_LinkRequest(
                    name: $typeForm->name,
                    link: $typeForm->link,
                );
            }
        } elseif ($menuElementEntity instanceof MenuGroupEntity) {
            $typeForm = new MenuGroupForm($formResponse->menuElementEntities, $menuElementEntity);

            if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                $request = new UpdateMenuElement_GroupRequest(
                    name: $typeForm->name,
                );
                $request->setParentId($typeForm->parent_id);
            }
        } elseif ($menuElementEntity instanceof MenuCatalogFilterEntity) {
            /** @var FormMenuElement_CatalogFilterResponse $formResponse */
            $typeForm = new MenuCatalogFilterForm($formResponse->menuElementEntities, $formResponse->catalogFilterEntities, $menuElementEntity);

            if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                $request = new UpdateMenuElement_CatalogFilterRequest(
                    menuName: empty($typeForm->name) ? null : $typeForm->name,
                    filterId: $typeForm->filter_id,
                    image: $typeForm->image,
                );
                $request->setParentId($typeForm->parent_id);
            }
        } elseif ($menuElementEntity instanceof MenuSeparatorEntity) {
            $typeForm = new MenuSeparatorForm();

            if ($typeForm->load(\Yii::$app->request->post()) && $typeForm->validate()) {
                $request = new UpdateMenuElement_SeparatorRequest();
            }
        }

        if (!is_null($typeForm)) {
            $form->typeForm = $typeForm;
        }

        if (!is_null($request)) {
            if ($form->load(\Yii::$app->request->post()) && $form->validate()) {
                $request->setMenuElementId($id);
                $request->setSort($form->sort);
                $request->setIsActive($form->active);
                $request->setIcon($form->icon);

                $this->update($request, $form);
            }
        }

        return $this->returnView($form);
    }

    public function actionDelete($id)
    {
        ($this->deleteMenuElementUseCase)(new DeleteMenuElementRequest($id));

        return $this->redirect('/admin/menu');
    }

    private function store(CreateMenuElementRequest $request, MenuForm $form): ?CreateMenuElementResponse
    {
        try {
            $response = ($this->createMenuElementUseCase)($request);
        } catch (IntegrityException $e) {
            $form->addError('sort', 'Элемент меню существует');
            return null;
        } catch (\Exception|\TypeError $e) {
            $form->addError('sort', 'Проверьте правильность введенных данных ' . $e->getMessage());
            return null;
        }

        return $response;
    }

    private function update(UpdateMenuElementRequest $request, MenuForm $form)
    {
        try {
            $response = ($this->updateMenuElementUseCase)($request);
        } catch (IntegrityException $e) {
            $form->addError('sort', 'Элемент меню существует');
            return null;
        } catch (\Exception|\TypeError $e) {
            $form->addError('sort', 'Проверьте правильность введенных данных ' . $e->getMessage());
            return null;
        }

        return $this->redirect('/admin/menu');
    }

    private function returnView(MenuForm $form)
    {
        return $this->render('form', [
            'model' => $form,
        ]);
    }
}