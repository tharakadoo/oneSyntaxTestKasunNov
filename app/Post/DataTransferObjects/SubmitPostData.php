<?php

namespace App\Post\DataTransferObjects;

use Illuminate\Validation\ValidationException;

final readonly class SubmitPostData
{
    public function __construct(
        public string $title,
        public string $description,
    ) {}

    public static function fromArray(array $data): self
    {
        if (empty($data['title'])) {
            throw ValidationException::withMessages(['title' => ['Title is required']]);
        }

        if (empty($data['description'])) {
            throw ValidationException::withMessages(['description' => ['Description is required']]);
        }

        return new self(
            title: $data['title'],
            description: $data['description'],
        );
    }
}
