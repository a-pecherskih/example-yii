<?php

namespace app\apps\Infrastructure\View\Form\Menu;

use app\apps\Domain\Entity\BrandEntity;
use app\apps\Domain\Entity\Menu\MenuBrandEntity;
use app\apps\Domain\Entity\Menu\MenuBrandItemEntity;
use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Infrastructure\View\Form\Menu\Trait\ParentMenuElementTrait;
use yii\base\Model;

class MenuBrandForm extends Model
{
    use ParentMenuElementTrait;

    public $parent_id;
    public $category_id;
    public $use_all_brands;
    public $brand_item_ids = [];
    public $isEdit;

    /**
     * @param MenuElementEntity[] $menuElements
     * @param BrandEntity[] $brandEntities
     * @param array $config
     */
    public function __construct(private readonly array $menuElements, private readonly array $categoryEntities, private readonly array $brandEntities, private ?MenuBrandEntity $menuBrandEntity = null, $config = [])
    {
        parent::__construct($config);

        if ($this->menuBrandEntity) {
            $this->isEdit = true;
            $this->parent_id = $this->menuBrandEntity->getParentElementId();
            $this->category_id = $this->menuBrandEntity->getCategoryEntity()->getId();
            $this->use_all_brands = $this->menuBrandEntity->isUseAllBrands();

            if (!$this->use_all_brands) {
                /** @var MenuBrandItemEntity $childMenuItem */
                foreach ($this->menuBrandEntity->getChildren() as $childMenuItem) {
                    $this->brand_item_ids[] = $childMenuItem->getBrandEntity()->getId();
                }
            }
        }
    }

    public function rules(): array
    {
        return [
            [['parent_id', 'category_id'], 'required'],
            [['use_all_brands'], 'boolean'],
            [['brand_item_ids'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'parent_id' => 'Родительский элемент',
            'category_id' => 'Категория',
            'use_all_brands' => 'Выводить все бренды',
            'brand_item_ids' => 'Конкретные бренды',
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

    public function getBrands(): array
    {
        $result = [];

        foreach ($this->brandEntities as $brandEntity) {
            $result[$brandEntity->getId()] = $brandEntity->getName() . ' (' . $brandEntity->getSlug() . ')';
        }

        return $result;
    }

    public function beforeValidate(): bool
    {
        if (is_string($this->brand_item_ids)) {
            $this->brand_item_ids = [];
        }

        if (!$this->use_all_brands && count($this->brand_item_ids) == 0) {
            $this->addError('brand_item_ids', 'Выберите конкретные бренды');
            return false;
        }

        return true;
    }
}