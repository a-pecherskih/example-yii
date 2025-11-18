<?php

namespace app\apps\Infrastructure\View\Form\Menu;

use app\apps\Application\Gateway\UploadedFile\UploadedFileGatewayFullPathRequest;
use app\apps\Application\Gateway\UploadedFile\UploadedFileGatewayInterface;
use app\apps\Domain\Entity\BrandEntity;
use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\Entity\Menu\MenuPopularBrandEntity;
use yii\base\Model;
use yii\web\UploadedFile;

class MenuPopularBrandForm extends Model
{
    public $category_id;
    public $brand_id;
    public $name;
    public $is_active;
    public $sort;
    public $image;
    public $image_preview = null;

    public function __construct(private array $categoryEntities, private array $brandEntities, private ?MenuPopularBrandEntity $menuPopularBrandEntity = null, $config = [])
    {
        parent::__construct($config);

        if ($this->menuPopularBrandEntity) {
            $this->category_id = $this->menuPopularBrandEntity->getCategoryEntity()->getId();
            $this->brand_id = $this->menuPopularBrandEntity->getBrandEntity()->getId();
            $this->name = $this->menuPopularBrandEntity->getName();
            $this->is_active = $this->menuPopularBrandEntity->isActive();
            $this->sort = $this->menuPopularBrandEntity->getSort();

            if ($menuPopularBrandEntity->getImageEntity()) {
                $fileGateway = \Yii::$container->get(UploadedFileGatewayInterface::class);
                $fileGatewayRequest = new UploadedFileGatewayFullPathRequest($menuPopularBrandEntity->getImageEntity());
                $this->image_preview = $fileGateway->getAbsolutePathToFile($fileGatewayRequest)->fullpath;
            }
        }
    }

    public function rules(): array
    {
        return [
            [['category_id', 'brand_id', 'sort'], 'required'],
            [['name'], 'string'],
            [['is_active'], 'boolean'],
            ['sort', 'integer'],
            [['image'], 'checkImage', 'skipOnEmpty' => false],
        ];
    }

    public function beforeValidate(): bool
    {
        if (parent::beforeValidate()) {
            $this->image = UploadedFile::getInstance($this, 'image');
            return true;
        }

        return false;
    }

    public function checkImage($attribute, $params, $validator): void
    {
        if (!is_null($this->$attribute)) {
            return;
        }

        if (is_null($this->$attribute) && !is_null($this->image_preview)) {
            return;
        }

        $this->addError($attribute, 'Необходимо заполнить «Изображение»');
    }

    public function attributeLabels(): array
    {
        return [
            'category_id' => 'Категория',
            'brand_id' => 'Бренд',
            'is_active' => 'Активность',
            'sort' => 'Сортировка',
            'image' => 'Картинка',
            'name' => 'Название',
        ];
    }

    public function getCategoryList()
    {
        $result = [];

        /** @var CategoryEntity $categoryEntity */
        foreach ($this->categoryEntities as $categoryEntity) {
            $result[$categoryEntity->getId()] = $categoryEntity->getName() . ' - ' . $categoryEntity->getSlug();
        }

        return $result;
    }

    public function getBrandList()
    {
        $brandsData = [];

        /** @var BrandEntity $brandEntity */
        foreach ($this->brandEntities as $brandEntity) {
            $brandsData[$brandEntity->getId()] = $brandEntity->getName() . ' - ' . $brandEntity->getSlug();
        }

        return $brandsData;
    }
}