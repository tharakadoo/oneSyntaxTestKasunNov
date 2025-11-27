<?php

namespace App\Post\UseCases;

use App\Post\DataTransferObjects\SubmitPostData;
use App\Post\Entities\Post;
use App\Post\Repositories\PostRepositoryInterface;

final readonly class PostSubmitUseCase
{
    public function __construct(
        private PostRepositoryInterface $posts,
    ) {}

    public function execute(array $data): Post
    {
        $dto = SubmitPostData::fromArray($data);

        return $this->posts->create([
            'title' => $dto->title,
            'description' => $dto->description,
        ]);
    }
}
