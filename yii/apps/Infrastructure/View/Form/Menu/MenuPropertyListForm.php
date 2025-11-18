<?php

namespace app\apps\Infrastructure\View\Form\Menu;

use app\apps\Domain\Entity\Menu\MenuPropertyListEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListItemEntity;
use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Domain\Entity\Property\PropertyListEntity;
use app\apps\Domain\Entity\Property\PropertyListItemEntity;
use app\apps\Infrastructure\View\Form\Menu\Trait\ParentMenuElementTrait;
use yii\base\Model;

class MenuPropertyListForm extends Model
{
    use ParentMenuElementTrait;

    public $parent_id;
    public $category_id;
    public $property_id;
    public $use_all_items;
    public $list_item_ids = [];
    public $isEdit;

    /**
     * @param MenuElementEntity[] $menuElements
     * @param PropertyListEntity[] $propertyEntities
     * @param array $config
     */
    public function __construct(
        private readonly array          $menuElements,
        private readonly array          $categoryEntities,
        private readonly array          $propertyEntities,
        private ?MenuPropertyListEntity $menuPropertyListEntity = null,
                                        $config = []
    )
    {
        parent::__construct($config);

        if ($this->menuPropertyListEntity) {
            $this->isEdit = true;
            $this->parent_id = $this->menuPropertyListEntity->getParentElementId();
            $this->category_id = $this->menuPropertyListEntity->getCategoryEntity()->getId();
            $this->property_id = $this->menuPropertyListEntity->getPropertyListEntity()->getId();
            $this->use_all_items = $this->menuPropertyListEntity->isUseAllItems();

            /** @var MenuPropertyListItemEntity $childElement */
            foreach ($this->menuPropertyListEntity->getChildren() as $childElement) {
                $this->list_item_ids[] = $childElement->getPropertyListItemEntity()->getId();
            }
        }
    }

    public function rules(): array
    {
        return [
            [['parent_id', 'category_id', 'property_id'], 'required'],
            [['use_all_items'], 'boolean'],
            [['list_item_ids'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'parent_id' => 'Родительский элемент',
            'category_id' => 'Категория',
            'property_id' => 'Свойство',
            'use_all_items' => 'Выводить все элементы свойства',
            'list_item_ids' => 'Конкретные элементы свойства',
        ];
    }

    public function getCategories(): array
    {
        $result = [];

        foreach ($this->categoryEntities as $categoryEntity) {
            $result[$categoryEntity->getId()] = $categoryEntity->getName() . ' (' . $categoryEntity->getSlug() . ')';
        }

        return $result;
    }

    public function getProperties(): array
    {
        $result = [];

        foreach ($this->propertyEntities as $property) {
            $result[$property->getId()] = $property->getName() . ' (' . $property->getSlug() . ')';
        }

        return $result;
    }

    public function beforeValidate(): bool
    {
        if (is_string($this->list_item_ids)) {
            $this->list_item_ids = [];
        }

        if ($this->property_id && !$this->use_all_items && count($this->list_item_ids) == 0) {
            $this->addError('list_item_ids', 'Выберите конкретные элементы');
            return false;
        }

        return true;
    }

    public function getListItems(): array
    {
        if (is_null($this->property_id)) return [];

        $property = null;

        foreach ($this->propertyEntities as $property) {
            if ($property->getId() == $this->property_id) break;
        }

        $result = [];

        /** @var PropertyListItemEntity $listItem */
        foreach ($property->getAvailableValues() as $listItem) {
            $result[$listItem->getId()] = $listItem->getName() . ' (' . $listItem->getSlug() . ')';
        }

        return $result;
    }
}