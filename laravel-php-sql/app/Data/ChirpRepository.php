<?php

namespace App\Data;

use Illuminate\Support\Facades\DB;

final class ChirpRepository
{
    private const SELECT = <<<'SQL'
        SELECT chirps.id, chirps.text, chirps.author_id, chirps.created_at, chirps.updated_at,
               authors.username AS author_username,
               authors.created_at AS author_created_at,
               authors.updated_at AS author_updated_at
        FROM chirps
        INNER JOIN authors ON authors.id = chirps.author_id
        SQL;

    public function __construct(private ChirpMapper $mapper) {}

    public function count(): int
    {
        return (int) DB::scalar('SELECT COUNT(*) FROM chirps');
    }

    /**
     * @return list<Chirp>
     */
    public function latest(int $limit, int $offset): array
    {
        $rows = DB::select(self::SELECT.' ORDER BY chirps.id DESC LIMIT ? OFFSET ?', [$limit, $offset]);

        return array_map($this->mapper->fromRow(...), $rows);
    }

    public function find(int $id): ?Chirp
    {
        $row = DB::selectOne(self::SELECT.' WHERE chirps.id = ?', [$id]);

        return $row === null ? null : $this->mapper->fromRow($row);
    }
}
