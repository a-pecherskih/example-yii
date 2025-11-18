<?php

namespace app\apps\Infrastructure\View\Form\Blog;

use app\apps\Domain\Entity\Blog\BlogTagEntity;
use yii\base\Model;

class BlogTagForm extends Model
{
    public $name;
    public $slug;

    public function __construct(private ?BlogTagEntity $blogTagEntity = null, $config = [])
    {
        parent::__construct($config);

        if ($this->blogTagEntity) {
            $this->name = $blogTagEntity->getName();
            $this->slug = $blogTagEntity->getSlug();
        }
    }

    public function rules(): array
    {
        return [
            [['name', 'slug'], 'required'],
            [['name', 'slug'], 'string', 'max' => 60],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'name' => 'Наименование',
            'slug' => 'Символьный код',
        ];
    }
}