<?php

namespace app\apps\Application\Gateway\Blog;

interface BlogGatewayInterface
{
    public function getBlogList(BlogGatewayRequest $request): BlogGatewayResponse;
}