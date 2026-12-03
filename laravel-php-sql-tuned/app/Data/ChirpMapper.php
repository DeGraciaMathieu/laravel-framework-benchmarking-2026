<?php

namespace App\Data;

final class ChirpMapper
{
    public function fromRow(object $row): Chirp
    {
        $author = new Author(
            id: (int) $row->author_id,
            username: $row->author_username,
            createdAt: $row->author_created_at,
            updatedAt: $row->author_updated_at,
        );

        return new Chirp(
            id: (int) $row->id,
            text: $row->text,
            createdAt: $row->created_at,
            updatedAt: $row->updated_at,
            author: $author,
        );
    }
}
