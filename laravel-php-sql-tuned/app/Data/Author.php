<?php

namespace App\Data;

use JsonSerializable;

final readonly class Author implements JsonSerializable
{
    public function __construct(
        public int $id,
        public string $username,
        public string $createdAt,
        public string $updatedAt,
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
