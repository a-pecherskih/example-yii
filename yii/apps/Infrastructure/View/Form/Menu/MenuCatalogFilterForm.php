<?php

namespace app\apps\Infrastructure\View\Form\Menu;

use app\apps\Application\Gateway\UploadedFile\UploadedFileGatewayFullPathRequest;
use app\apps\Application\Gateway\UploadedFile\UploadedFileGatewayInterface;
use app\apps\Domain\Entity\Filter\CatalogFilterEntity;
use app\apps\Domain\Entity\Menu\MenuCatalogFilterEntity;
use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Infrastructure\View\Form\Menu\Trait\ParentMenuElementTrait;
use yii\base\Model;
use yii\web\UploadedFile;

class MenuCatalogFilterForm extends Model
{
    use ParentMenuElementTrait;

    public $parent_id;
    public $filter_id;
    public $name;
    public $image;
    public $image_preview = null;

    /**
     * @param MenuElementEntity[] $menuElements
     * @param CatalogFilterEntity[] $catalogFilterEntities
     * @param array $config
     */
    public function __construct(private readonly array $menuElements, private readonly array $catalogFilterEntities, private ?MenuCatalogFilterEntity $menuCatalogFilterEntity = null, $config = [])
    {
        parent::__construct($config);

        if ($this->menuCatalogFilterEntity) {
            $this->parent_id = $this->menuCatalogFilterEntity->getParentElementId();
            $this->filter_id = $this->menuCatalogFilterEntity->getFilterEntity()->getId();
            $this->name = $this->menuCatalogFilterEntity->getMenuName();

            if ($this->menuCatalogFilterEntity->getImage()) {
                $fileGateway = \Yii::$container->get(UploadedFileGatewayInterface::class);
                $fileGatewayRequest = new UploadedFileGatewayFullPathRequest($this->menuCatalogFilterEntity->getIcon());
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
            [['parent_id', 'filter_id'], 'required'],
            [['image', 'name'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'parent_id' => 'Родительский элемент',
            'filter_id' => 'Фильтр',
            'name' => 'Наименование в меню',
            'image' => 'Картинка',
        ];
    }

    public function getCatalogFilters(): array
    {
        $result = [];

        foreach ($this->catalogFilterEntities as $catalogFilterEntity) {
            $result[$catalogFilterEntity->getId()] = $catalogFilterEntity->getName();
        }

        return $result;
    }
}