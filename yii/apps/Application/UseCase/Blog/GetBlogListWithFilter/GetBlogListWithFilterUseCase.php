<?php

namespace app\apps\Application\UseCase\Blog\GetBlogListWithFilter;

use app\apps\Application\Gateway\Blog\BlogGateway_BlogResponse;
use app\apps\Application\Gateway\Blog\BlogGateway_CategoryResponse;
use app\apps\Application\Gateway\Blog\BlogGateway_ShowByResponse;
use app\apps\Application\Gateway\Blog\BlogGateway_SortResponse;
use app\apps\Application\Gateway\Blog\BlogGateway_TagResponse;
use app\apps\Application\Gateway\Blog\BlogGatewayInterface;
use app\apps\Application\Gateway\Blog\BlogGatewayRequest;
use app\apps\Application\Gateway\Blog\BlogGatewayResponse;
use app\apps\Domain\Entity\Filter\BlogFilterEntity;
use app\apps\Domain\Factory\FilterFactoryInterface;
use app\apps\Domain\Repository\Blog\BlogCategoryRepositoryInterface;
use app\apps\Domain\Repository\Blog\BlogRepositoryInterface;
use app\apps\Domain\Repository\Blog\BlogTagRepositoryInterface;
use app\apps\Domain\ValueObject\StringValue;

class GetBlogListWithFilterUseCase
{
    public function __construct(
        private BlogRepositoryInterface         $blogRepository,
        private FilterFactoryInterface          $filterFactory,
        private BlogCategoryRepositoryInterface $blogCategoryRepository,
        private BlogTagRepositoryInterface      $blogTagRepository,
        private BlogGatewayInterface            $blogGateway
    )
    {
    }

    public function __invoke(GetBlogListWithFilterRequest $request): GetBlogListWithFilterResponse
    {
        $categoryEntities = $this->blogCategoryRepository->getActive();
        $tagEntities = $this->blogTagRepository->all();
        $blogCategoryEntity = null;
        $blogTagEntity = null;

        if (!is_null($request->categorySlug)) {
            $blogCategoryEntity = $this->blogCategoryRepository->findBySlug(new StringValue($request->categorySlug));
        }

        if (!is_null($request->tagSlug)) {
            $blogTagEntity = $this->blogTagRepository->findBySlug(new StringValue($request->tagSlug));
        }

        $sortEntity = null;
        if (!is_null($request->sort)) {
            $sortEntity = $this->filterFactory->createSortEntityFromQueryByBlog($request->sort);
        }

        $paginationEntity = null;
        if (!is_null($request->page)) {
            $paginationEntity = $this->filterFactory->createPaginationEntity($request->page, $request->perPage);
        }

        $blogFilterEntity = $this->filterFactory->createBlogFilter(blogCategoryEntity: $blogCategoryEntity, blogTagEntity: $blogTagEntity, sortEntity: $sortEntity, paginationEntity: $paginationEntity);
        $blogEntities = $this->blogRepository->getList($blogFilterEntity);
        $this->blogRepository->setTotalListCount($blogFilterEntity);

        $gatewayRequest = new BlogGatewayRequest($blogFilterEntity, $blogEntities, $categoryEntities, $tagEntities);
        $gatewayResponse = $this->blogGateway->getBlogList($gatewayRequest);

        return $this->formResponse($blogFilterEntity, $gatewayResponse);
    }

    private function formResponse(BlogFilterEntity $filterEntity, BlogGatewayResponse $gatewayResponse): GetBlogListWithFilterResponse
    {
        $categories = [];
        $tags = [];
        $blogs = [];
        $sorts = [];
        $showBy = [];

        /** @var BlogGateway_CategoryResponse $categoryResponse */
        foreach ($gatewayResponse->categories as $categoryResponse) {
            $categories[] = new GetBlogListWithFilter_CategoryResponse(name: $categoryResponse->name->getValue(), slug: $categoryResponse->slug->getValue(), url: $categoryResponse->url->getValue());
        }

        /** @var BlogGateway_TagResponse $tagResponse */
        foreach ($gatewayResponse->tags as $tagResponse) {
            $tags[] = new GetBlogListWithFilter_TagResponse(name: $tagResponse->name->getValue(), slug: $tagResponse->slug->getValue(), url: $tagResponse->url->getValue());
        }

        /** @var BlogGateway_BlogResponse $blogResponse */
        foreach ($gatewayResponse->blogs as $blogResponse) {
            $blogTags = [];
            $blogCategories = [];

            foreach ($blogResponse->categories as $categoryResponse) {
                $blogCategories[] = new GetBlogListWithFilter_CategoryResponse(name: $categoryResponse->name->getValue(), slug: $categoryResponse->slug->getValue(), url: $categoryResponse->url->getValue());
            }

            /** @var BlogGateway_TagResponse $tagResponse */
            foreach ($blogResponse->tags as $tagResponse) {
                $blogTags[] = new GetBlogListWithFilter_TagResponse(name: $tagResponse->name->getValue(), slug: $tagResponse->slug->getValue(), url: $tagResponse->url->getValue());
            }

            $blogs[] = new GetBlogListWithFilter_BlogResponse(
                name: $blogResponse->name->getValue(),
                slug: $blogResponse->slug->getValue(),
                url: $blogResponse->url->getValue(),
                previewUrl: $blogResponse->previewUrl->getValue(),
                createdAt: $blogResponse->createdAt->getValue(),
                category: $blogCategories[0],
                categories: $blogCategories,
                tags: $blogTags
            );
        }

        $pagination = new GetBlogListWithFilter_PaginationResponse($filterEntity->getPaginationEntity()->getPage(), $filterEntity->getPaginationEntity()->getPerPage(), $filterEntity->getPaginationEntity()->getTotalCount());


        /** @var BlogGateway_SortResponse $sortResponse */
        foreach ($gatewayResponse->sorts as $sortResponse) {
            $sorts[] = new GetBlogListWithFilter_SortResponse($sortResponse->name->getValue(), $sortResponse->value->getValue(), $sortResponse->active);
        }

        /** @var BlogGateway_ShowByResponse $showByResponse */
        foreach ($gatewayResponse->showBy as $showByResponse) {
            $showBy[] = new GetBlogListWithFilter_ShowByResponse($showByResponse->name->getValue(), $showByResponse->value, $showByResponse->active);
        }

        return new GetBlogListWithFilterResponse(categories: $categories, tags: $tags, blogs: $blogs, pagination: $pagination, sorts: $sorts, showBy: $showBy);
    }
}