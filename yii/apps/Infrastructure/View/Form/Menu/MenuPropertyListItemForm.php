<?php

namespace app\apps\Infrastructure\View\Form\Menu;

use app\apps\Application\Gateway\UploadedFile\UploadedFileGatewayFullPathRequest;
use app\apps\Application\Gateway\UploadedFile\UploadedFileGatewayInterface;
use app\apps\Domain\Entity\Menu\MenuPropertyListItemEntity;
use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Domain\Entity\Property\PropertyListEntity;
use app\apps\Domain\Entity\Property\PropertyListItemEntity;
use app\apps\Infrastructure\View\Form\Menu\Trait\ParentMenuElementTrait;
use yii\base\Model;
use yii\web\UploadedFile;

class MenuPropertyListItemForm extends Model
{
    use ParentMenuElementTrait;

    public $parent_id;
    public $category_id;
    public $property_id;
    public $property_list_item_id;
    public $image;
    public $image_preview = null;
    public $isEdit;

    /**
     * @param MenuElementEntity[] $menuElements
     * @param PropertyListEntity[] $propertyEntities
     * @param array $config
     */
    public function __construct(
        private readonly array              $menuElements,
        private readonly array              $categoryEntities,
        private readonly array              $propertyEntities,
        private ?MenuPropertyListItemEntity $menuPropertyListItemEntity = null,
                                            $config = []
    )
    {
        parent::__construct($config);

        if (!is_null($this->menuPropertyListItemEntity)) {
            $this->isEdit = true;
            $this->parent_id = $this->menuPropertyListItemEntity->getParentElementId();
            $this->category_id = $this->menuPropertyListItemEntity->getCategoryEntity()->getId();
            $this->property_id = $this->menuPropertyListItemEntity->getPropertyListEntity()->getId();
            $this->property_list_item_id = $this->menuPropertyListItemEntity->getPropertyListItemEntity()->getId();

            if ($menuPropertyListItemEntity->getImage()) {
                $fileGateway = \Yii::$container->get(UploadedFileGatewayInterface::class);
                $fileGatewayRequest = new UploadedFileGatewayFullPathRequest($menuPropertyListItemEntity->getImage());
                $this->image_preview = $fileGateway->getAbsolutePathToFile($fileGatewayRequest)->fullpath;
            }
        }
    }

    public function beforeValidate(): bool
    {
        if (parent::beforeValidate()) {
            $this->image = UploadedFile::getInstance($this, 'image');
            return true;
        }

        return false;
    }

    public function rules(): array
    {
        return [
            [['parent_id', 'category_id', 'property_id', 'property_list_item_id'], 'required'],
            [['image'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'parent_id' => 'Родительский элемент',
            'category_id' => 'Категория',
            'property_id' => 'Свойство',
            'property_list_item_id' => 'Конкретный элемент списка',
            'image' => 'Изображение',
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