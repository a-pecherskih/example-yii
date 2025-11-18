<?php

namespace app\apps\Domain\Repository\Blog;

use app\apps\Domain\Entity\BlogEntity;
use app\apps\Domain\Entity\Filter\BlogFilterEntity;

interface BlogRepositoryInterface
{
    public function findById(int $id): ?BlogEntity;
    public function create(BlogEntity $blogEntity, ?int $oldId = null): void;
    public function update(int $id, BlogEntity $blogEntity): void;
    public function delete(int $id): void;
    public function addVisitorToBlog(int $blogId, int $userIp2Long, \DateTime $createdAt): void;
    public function addLikeToBlog(int $blogId, int $userIp2Long, \DateTime $createdAt): void;
    /**
     * @param BlogFilterEntity $blogFilterEntity
     * @return BlogEntity[]
     */
    public function getList(BlogFilterEntity $blogFilterEntity): array;
    public function setTotalListCount(BlogFilterEntity $blogFilterEntity): void;
}