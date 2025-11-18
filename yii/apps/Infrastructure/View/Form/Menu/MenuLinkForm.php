<?php

namespace app\apps\Infrastructure\View\Form\Menu;

use app\apps\Domain\Entity\Menu\MenuLinkEntity;
use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Infrastructure\View\Form\Menu\Trait\ParentMenuElementTrait;
use yii\base\Model;

class MenuLinkForm extends Model
{
    use ParentMenuElementTrait;

    public $parent_id;
    public $name;
    public $link;
    public $isEdit;

    /**
     * @param MenuElementEntity[] $menuElements
     * @param array $config
     */
    public function __construct(private readonly array $menuElements, private ?MenuLinkEntity $menuLinkEntity = null, $config = [])
    {
        parent::__construct($config);

        if ($this->menuLinkEntity) {
            $this->parent_id = $this->menuLinkEntity->getParentElementId();
            $this->name = $this->menuLinkEntity->getName();
            $this->link = $this->menuLinkEntity->getUrl()->getValue();
        }
    }

    public function rules(): array
    {
        return [
            [['name', 'link'], 'required'],
            [['name', 'link'], 'string'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'parent_id' => 'Родительский элемент',
            'name' => 'Заголовок',
            'link' => 'Ссылка',
        ];
    }
}