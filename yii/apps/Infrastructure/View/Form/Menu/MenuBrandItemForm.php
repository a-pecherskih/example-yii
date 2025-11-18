<?php

namespace app\apps\Infrastructure\View\Form\Menu;

use app\apps\Domain\Entity\BrandEntity;
use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\Entity\Menu\MenuBrandItemEntity;
use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Infrastructure\View\Form\Menu\Trait\ParentMenuElementTrait;
use yii\base\Model;

class MenuBrandItemForm extends Model
{
    use ParentMenuElementTrait;

    public $parent_id;
    public $category_id;
    public $brand_id;
    public $isEdit;

    /**
     * @param MenuElementEntity[] $menuElements
     * @param CategoryEntity[] $categoryEntities
     * @param BrandEntity[] $brandEntities
     * @param array $config
     */
    public function __construct(private readonly array $menuElements, private readonly array $categoryEntities, private readonly array $brandEntities, private ?MenuBrandItemEntity $menuBrandItemEntity = null, $config = [])
    {
        parent::__construct($config);

        if ($this->menuBrandItemEntity) {
            $this->isEdit = true;
            $this->parent_id = $this->menuBrandItemEntity->getParentElementId();
            $this->category_id = $this->menuBrandItemEntity->getCategoryEntity()->getId();
            $this->brand_id = $this->menuBrandItemEntity->getBrandEntity()->getId();
        }
    }

    public function rules(): array
    {
        return [
            [['parent_id', 'category_id', 'brand_id'], 'required'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'parent_id' => 'Родительский элемент',
            'category_id' => 'Категория',
            'brand_id' => 'Бренд',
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
}