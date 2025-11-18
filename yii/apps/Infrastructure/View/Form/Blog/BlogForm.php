<?php

namespace app\apps\Infrastructure\View\Form\Blog;

use app\apps\Domain\Entity\Blog\BlogCategoryEntity;
use app\apps\Domain\Entity\Blog\BlogTagEntity;
use app\apps\Domain\Entity\BlogEntity;
use app\apps\Domain\Entity\CategoryEntity;
use yii\base\Model;

class BlogForm extends Model
{
    public $name;
    public $slug;
    public $preview_text;
    public $detail_text;
    public $is_active;
    public $is_archive;
    public $is_event;
    public $event_from;
    public $event_to;
    public $created_at;
    public $sort;

    public $categories = [];
    public $tags = [];

    /**
     * @param BlogCategoryEntity[] $blogCategoryEntities
     * @param BlogTagEntity[] $blogTagEntities
     */
    public function __construct(private array $blogCategoryEntities, private array $blogTagEntities, ?BlogEntity $blogEntity, $config = [])
    {
        parent::__construct($config);

        if (!is_null($blogEntity)) {
            $this->name = $blogEntity->getName();
            $this->slug = $blogEntity->getSlug();
            $this->preview_text = $blogEntity->getPreviewText();
            $this->detail_text = $blogEntity->getDetailText();
            $this->is_active = $blogEntity->isActive();
            $this->is_archive = $blogEntity->isArchive();
            $this->created_at = $blogEntity->getCreatedAt();
            $this->sort = $blogEntity->getSort();

            if (!is_null($blogEntity->getBlogEventEntity())) {
                $this->is_event = true;
                $this->event_from = $blogEntity->getBlogEventEntity()->getFrom()->format('Y-m-d');
                $this->event_to = $blogEntity->getBlogEventEntity()->getTo()->format('Y-m-d');
            }

            /** @var BlogCategoryEntity $categoryEntity */
            foreach ($blogEntity->getCategories() as $categoryEntity) {
                $this->categories[] = $categoryEntity->getId();
            }

            /** @var BlogTagEntity $tagEntity */
            foreach ($blogEntity->getTags() as $tagEntity) {
                $this->tags[] = $tagEntity->getId();
            }
        }
    }

    public function rules(): array
    {
        return [
            [['name', 'slug', 'categories', 'tags', 'preview_text', 'detail_text'], 'required'],
            [['slug', 'name'], 'string', 'max' => 255],
            [['slug', 'name', 'preview_text', 'detail_text'], 'string'],
            [['event_from', 'event_to', 'created_at'], 'safe'],
            [['is_active', 'is_archive', 'is_event'], 'boolean'],
            ['categories', 'each', 'rule' => ['integer']],
            ['tags', 'each', 'rule' => ['integer']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'name' => 'Наименование',
            'slug' => 'Slug',
            'categories' => 'Категории',
            'tags' => 'Теги',
            'is_active' => 'Активность',
            'is_archive' => 'Архивная запись',
            'is_event' => 'Событие',
            'event_from' => 'Дата начала события',
            'event_to' => 'Дата окончания события',
//            'preview_picture' => 'Превью',
            'preview_text' => 'Вступление',
//            'detail_picture' => 'Картинка для детального просмотра',
            'detail_text' => 'Полный текст',
            'created_at' => 'Дата создания',
            'sort' => 'Сортировка',
        ];
    }

    public function getCategoriesList()
    {
        $list = [];

        /** @var CategoryEntity $categoryEntity */
        foreach ($this->blogCategoryEntities as $categoryEntity) {

            $list[$categoryEntity->getId()] = $categoryEntity->getName();
        }

        return $list;
    }

    public function getTagsList()
    {
        $list = [];

        /** @var BlogTagEntity $tagEntity */
        foreach ($this->blogTagEntities as $tagEntity) {

            $list[$tagEntity->getId()] = $tagEntity->getName();
        }

        return $list;
    }
}