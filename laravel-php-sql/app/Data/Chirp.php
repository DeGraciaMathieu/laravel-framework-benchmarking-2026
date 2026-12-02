<?php

namespace App\Data;

use DateTimeImmutable;
use JsonSerializable;

final readonly class Chirp implements JsonSerializable
{
    public function __construct(
        public int $id,
        public string $text,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
        public Author $author,
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'text' => $this->text,
            'author_id' => $this->author->id,
            'created_at' => $this->createdAt->format(Timestamp::JSON_FORMAT),
            'updated_at' => $this->updatedAt->format(Timestamp::JSON_FORMAT),
            'author' => $this->author,
        ];
    }
}
