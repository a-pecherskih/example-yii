<?php

namespace app\apps\Infrastructure\View\Form\Menu;

use app\apps\Domain\Entity\Menu\MenuGroupEntity;
use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Infrastructure\View\Form\Menu\Trait\ParentMenuElementTrait;
use yii\base\Model;

class MenuGroupForm extends Model
{
    use ParentMenuElementTrait;

    public $parent_id;
    public $name;
    public $isEdit;

    /**
     * @param MenuElementEntity[] $menuElements
     * @param array $config
     */
    public function __construct(private readonly array $menuElements, private MenuGroupEntity $menuGroupEntity, $config = [])
    {
        parent::__construct($config);

        if ($this->menuGroupEntity) {
            $this->isEdit = true;
            $this->parent_id = $menuGroupEntity->getParentElementId();
            $this->name = $menuGroupEntity->getName();
        }
    }

    public function rules(): array
    {
        return [
            [['name'], 'required'],
            [['name'], 'string'],
            [['parent_id'], 'integer'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'parent_id' => 'Родительский элемент',
            'name' => 'Заголовок',
        ];
    }
}