<?php

namespace App\Data;

use JsonSerializable;

final readonly class Chirp implements JsonSerializable
{
    public function __construct(
        public int $id,
        public string $text,
        public string $createdAt,
        public string $updatedAt,
        public Author $author,
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'text' => $this->text,
            'author_id' => $this->author->id,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'author' => $this->author,
        ];
    }
}
