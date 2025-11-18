<?php

namespace app\apps\Infrastructure\View\Form\Menu;

use app\apps\Application\Gateway\UploadedFile\UploadedFileGatewayFullPathRequest;
use app\apps\Application\Gateway\UploadedFile\UploadedFileGatewayInterface;
use app\apps\Domain\Entity\Menu\MenuBrandEntity;
use app\apps\Domain\Entity\Menu\MenuBrandItemEntity;
use app\apps\Domain\Entity\Menu\MenuCatalogFilterEntity;
use app\apps\Domain\Entity\Menu\MenuCategoryEntity;
use app\apps\Domain\Entity\Menu\MenuGroupEntity;
use app\apps\Domain\Entity\Menu\MenuLinkEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListItemEntity;
use app\apps\Domain\Entity\Menu\MenuSeparatorEntity;
use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Domain\ValueObject\MenuType;
use yii\base\Model;
use yii\web\UploadedFile;

class MenuForm extends Model
{
    public ?int $id = null;
    public $type;
    public $active;
    public $sort;

    public $typeForm;
    public $icon;
    public $icon_preview = null;

    public function __construct(protected ?MenuElementEntity $menuElementEntity = null, array $config = [])
    {
        parent::__construct($config);

        if (!is_null($this->menuElementEntity)) {
            $this->type = $this->getTypeByMenuElementEntity();
            $this->id = $this->menuElementEntity->getBaseElementId();

            $this->active = $this->menuElementEntity->isActive();
            $this->sort = $this->menuElementEntity->getSort();

            if (!is_null($this->menuElementEntity->getIcon())) {
                $fileGateway = \Yii::$container->get(UploadedFileGatewayInterface::class);
                $fileGatewayRequest = new UploadedFileGatewayFullPathRequest($this->menuElementEntity->getIcon());
                $this->icon_preview = $fileGateway->getAbsolutePathToFile($fileGatewayRequest)->fullpath;
            }
        }
    }

    protected function internalForms(): array
    {
        return ['typeForm'];
    }

    public function beforeValidate(): bool
    {
        if (parent::beforeValidate()) {
            $this->icon = UploadedFile::getInstance($this, 'icon');

            return true;
        }

        return false;
    }

    public function rules(): array
    {
        return [
            [['type'], 'required'],
            ['sort', 'required', 'when' => function (MenuForm $model) {
                return !is_null($model->typeForm);
            }],
            [['active'], 'boolean'],
            [['sort'], 'integer'],
            [['icon'], 'safe', 'skipOnEmpty' => false],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'type' => 'Тип',
            'active' => 'Активность',
            'sort' => 'Сортировка',
            'icon' => 'Иконка',
        ];
    }

    public function getTypeByMenuElementEntity(): ?string
    {
        return match ($this->menuElementEntity::class) {
            MenuCategoryEntity::class => MenuType::Category->name,
            MenuLinkEntity::class => MenuType::Link->name,
            MenuPropertyListEntity::class => MenuType::PropertyList->name,
            MenuPropertyListItemEntity::class => MenuType::PropertyListItem->name,
            MenuBrandEntity::class => MenuType::Brand->name,
            MenuBrandItemEntity::class => MenuType::BrandItem->name,
            MenuGroupEntity::class => MenuType::Group->name,
            MenuSeparatorEntity::class => MenuType::Separator->name,
            MenuCatalogFilterEntity::class => MenuType::CatalogFilter->name,
            default => null
        };
    }

    public function getTypes(): array
    {
        return [
            MenuType::Category->name => 'Категория',
            MenuType::PropertyList->name => 'Свойство',
            MenuType::PropertyListItem->name => 'Конкретный элемент свойства',
            MenuType::Brand->name => 'Бренды',
            MenuType::BrandItem->name => 'Конкретный бренд',
            MenuType::Group->name => 'Группа',
            MenuType::Link->name => 'Ссылка',
            MenuType::CatalogFilter->name => 'Фильтр в каталоге',
            MenuType::Separator->name => 'Разделитель',
        ];
    }
}