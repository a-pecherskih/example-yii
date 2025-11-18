<?php

namespace app\apps\Infrastructure\Gateway;

use app\apps\Application\Gateway\Blog\BlogGateway_BlogResponse;
use app\apps\Application\Gateway\Blog\BlogGateway_CategoryResponse;
use app\apps\Application\Gateway\Blog\BlogGateway_ShowByResponse;
use app\apps\Application\Gateway\Blog\BlogGateway_SortResponse;
use app\apps\Application\Gateway\Blog\BlogGateway_TagResponse;
use app\apps\Application\Gateway\Blog\BlogGatewayInterface;
use app\apps\Application\Gateway\Blog\BlogGatewayRequest;
use app\apps\Application\Gateway\Blog\BlogGatewayResponse;
use app\apps\Application\Gateway\Url\UrlGatewayInterface;
use app\apps\Domain\Entity\Blog\BlogCategoryEntity;
use app\apps\Domain\Entity\Blog\BlogTagEntity;
use app\apps\Domain\Entity\BlogEntity;
use app\apps\Domain\Entity\Filter\PaginationEntity;
use app\apps\Domain\Entity\Filter\SortEntity;
use app\apps\Domain\ValueObject\Filter\OrderByDirectionType;
use app\apps\Domain\ValueObject\Filter\OrderByType\BlogOrderByType;
use app\apps\Domain\ValueObject\StringValue;
use app\apps\Domain\ValueObject\UrlValue;

class BlogGateway implements BlogGatewayInterface
{
    public function __construct(private UrlGatewayInterface $urlGateway)
    {
    }

    public function getBlogList(BlogGatewayRequest $request): BlogGatewayResponse
    {
        $filterEntity = $request->filterEntity;

        $sorts = $this->getSorts($filterEntity->getSortEntity());
        $showBy = $this->getShowBy($filterEntity->getPaginationEntity());
        $categories = $this->getCategories($request->blogCategoryEntities);
        $tags = $this->getTags($request->blogTagEntities);
        $blogs = $this->getBlogs($request->blogs);

        return new BlogGatewayResponse(categories: $categories, tags: $tags, blogs: $blogs, sorts: $sorts, showBy: $showBy);
    }


    /**
     * @param BlogCategoryEntity[] $blogCategoryEntities
     * @return BlogGateway_CategoryResponse[]
     */
    private function getCategories(array $blogCategoryEntities): array
    {
        $categories = [];

        foreach ($blogCategoryEntities as $blogCategoryEntity) {
            $categories[] = new BlogGateway_CategoryResponse(name: new StringValue($blogCategoryEntity->getName()), slug: new StringValue($blogCategoryEntity->getSlug()), url: $this->urlGateway->getUrlByBlogCategory($blogCategoryEntity));
        }

        return $categories;
    }

    /**
     * @param BlogTagEntity[] $blogTagEntities
     * @return BlogGateway_TagResponse[]
     */
    private function getTags(array $blogTagEntities): array
    {
        $tags = [];

        foreach ($blogTagEntities as $blogTagEntity) {
            $tags[] = new BlogGateway_TagResponse(name: new StringValue($blogTagEntity->getName()), slug: new StringValue($blogTagEntity->getSlug()), url: $this->urlGateway->getUrlByBlogTag($blogTagEntity));
        }

        return $tags;
    }

    /**
     * @param BlogEntity[] $blogEntities
     * @return BlogGateway_BlogResponse[]
     */
    private function getBlogs(array $blogEntities): array
    {
        $blogs = [];

        foreach ($blogEntities as $blogEntity) {
            $categories = [];
            $tags = [];
            $previewUrl = $this->urlGateway->getImageLink($blogEntity->getPreviewPicture());

            foreach ($blogEntity->getCategories() as $categoryEntity) {
                $categories[] = new BlogGateway_CategoryResponse(name: new StringValue($categoryEntity->getName()), slug: new StringValue($categoryEntity->getSlug()), url: new UrlValue($categoryEntity->getSlug()));
            }

            foreach ($blogEntity->getTags() as $tagEntity) {
                $tags[] = new BlogGateway_TagResponse(name: new StringValue($tagEntity->getName()), slug: new StringValue($tagEntity->getSlug()), url: new UrlValue($tagEntity->getSlug()));
            }

            $blogs[] = new BlogGateway_BlogResponse(
                name: new StringValue($blogEntity->getName()),
                slug: new StringValue($blogEntity->getSlug()),
                url: $this->urlGateway->getUrlByBlog($blogEntity->getCategories()[0], $blogEntity),
                previewUrl: $previewUrl,
                createdAt: new StringValue($blogEntity->getCreatedAt()->format('Y-m-d')),
                categories: $categories,
                tags: $tags
            );
        }

        return $blogs;
    }

    /**
     * @param SortEntity $sortEntity
     * @return BlogGateway_SortResponse[]
     */
    private function getSorts(SortEntity $sortEntity): array
    {
        $availableSorts = [
            'Сначала новые' => new SortEntity(BlogOrderByType::Date, OrderByDirectionType::DESC),
            'Сначала старые' => new SortEntity(BlogOrderByType::Date, OrderByDirectionType::ASC),
            'По популярности (убывание)' => new SortEntity(BlogOrderByType::Popular, OrderByDirectionType::DESC),
            'По популярности (возрастание)' => new SortEntity(BlogOrderByType::Popular, OrderByDirectionType::ASC),
        ];

        $userSortQuery = $sortEntity->getQuery();

        $result = [];

        /**
         * @var  $key
         * @var SortEntity $availableSort
         */
        foreach ($availableSorts as $key => $availableSort) {
            $name = $key;
            $query = $availableSort->getQuery();
            $active = $query == $userSortQuery;

            $result[] = new BlogGateway_SortResponse(new StringValue($name), new StringValue($query), $active);
        }

        return $result;
    }

    /**
     * @param PaginationEntity $paginationEntity
     * @return BlogGateway_ShowByResponse[]
     */
    private function getShowBy(PaginationEntity $paginationEntity): array
    {
        return [
            new BlogGateway_ShowByResponse(new StringValue('5'), 5, $paginationEntity->getPerPage() == 4),
            new BlogGateway_ShowByResponse(new StringValue('10'), 10, $paginationEntity->getPerPage() == 5),
        ];
    }
}