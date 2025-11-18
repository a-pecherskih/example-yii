<?php

namespace app\apps\Infrastructure\View\Form\Menu;

use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\Entity\Menu\MenuCategoryEntity;
use yii\base\Model;

class MenuCategoryForm extends Model
{
    public $category_id;
    public $all_name;
    public $all_link;
    public $isEdit;

    /**
     * @param CategoryEntity[] $categories
     * @param MenuCategoryEntity|null $menuCategoryEntity
     * @param array $config
     */
    public function __construct(private readonly array $categories, private ?MenuCategoryEntity $menuCategoryEntity = null, $config = [])
    {
        parent::__construct($config);

        if ($this->menuCategoryEntity) {
            $this->isEdit = true;
            $this->category_id = $this->menuCategoryEntity->getCategoryEntity()->getId();
            $this->all_name = $this->menuCategoryEntity->getAllName();
            $this->all_link = $this->menuCategoryEntity->getAllLink();
        }
    }

    public function rules(): array
    {
        return [
            [['category_id'], 'required'],
            [['all_name', 'all_link'], 'string'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'category_id' => 'Категория',
            'all_name' => 'Заголовок для всех товаров категории',
            'all_link' => 'Ссылка на все товары (необязательно)',
        ];
    }

    public function getCategories(): array
    {
        $result = [];

        foreach ($this->categories as $category) {
            $result[$category->getId()] = $category->getName();
        }

        return $result;
    }
}