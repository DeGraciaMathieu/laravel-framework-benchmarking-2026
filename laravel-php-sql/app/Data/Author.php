<?php

namespace App\Data;

use DateTimeImmutable;
use JsonSerializable;

final readonly class Author implements JsonSerializable
{
    public function __construct(
        public int $id,
        public string $username,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'created_at' => $this->createdAt->format(Timestamp::JSON_FORMAT),
            'updated_at' => $this->updatedAt->format(Timestamp::JSON_FORMAT),
        ];
    }
}
