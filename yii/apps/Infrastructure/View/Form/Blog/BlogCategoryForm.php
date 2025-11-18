<?php

namespace app\apps\Infrastructure\View\Form\Blog;

use app\apps\Domain\Entity\Blog\BlogCategoryEntity;
use app\apps\Domain\Entity\CategoryEntity;
use yii\base\Model;

class BlogCategoryForm extends Model
{
    public $name;
    public $slug;
    public $is_active;

    public function __construct(private ?BlogCategoryEntity $blogCategoryEntity = null, $config = [])
    {
        parent::__construct($config);

        if ($this->blogCategoryEntity) {
            $this->name = $blogCategoryEntity->getName();
            $this->slug = $blogCategoryEntity->getSlug();
            $this->is_active = $blogCategoryEntity->isActive();
        }
    }

    public function rules(): array
    {
        return [
            [['name', 'slug'], 'required'],
            [['name', 'slug'], 'string', 'max' => 60],
            ['is_active', 'boolean'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'name' => 'Наименование',
            'slug' => 'Символьный код',
            'is_active' => 'Активность',
        ];
    }
}