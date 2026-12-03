<?php

namespace App\Data;

use Illuminate\Support\Facades\DB;

final class ChirpRepository
{
    private const COLUMNS = <<<'SQL'
        chirps.id, chirps.text, chirps.author_id,
        DATE_FORMAT(chirps.created_at, '%Y-%m-%dT%H:%i:%s.%fZ') AS created_at,
        DATE_FORMAT(chirps.updated_at, '%Y-%m-%dT%H:%i:%s.%fZ') AS updated_at,
        authors.username AS author_username,
        DATE_FORMAT(authors.created_at, '%Y-%m-%dT%H:%i:%s.%fZ') AS author_created_at,
        DATE_FORMAT(authors.updated_at, '%Y-%m-%dT%H:%i:%s.%fZ') AS author_updated_at
        FROM chirps
        INNER JOIN authors ON authors.id = chirps.author_id
        SQL;

    public function __construct(private ChirpMapper $mapper) {}

    /**
     * The window function counts every chirp before LIMIT applies, so the
     * page and its total come back in one round trip.
     *
     * @return array{list<Chirp>, int}
     */
    public function latest(int $limit, int $offset): array
    {
        $rows = DB::select('SELECT COUNT(*) OVER () AS total, '.self::COLUMNS.' ORDER BY chirps.id DESC LIMIT ? OFFSET ?', [$limit, $offset]);

        // A page past the end has no row to carry the total.
        $total = $rows === [] ? $this->count() : (int) $rows[0]->total;

        return [array_map($this->mapper->fromRow(...), $rows), $total];
    }

    public function find(int $id): ?Chirp
    {
        $row = DB::selectOne('SELECT '.self::COLUMNS.' WHERE chirps.id = ?', [$id]);

        return $row === null ? null : $this->mapper->fromRow($row);
    }

    private function count(): int
    {
        return (int) DB::scalar('SELECT COUNT(*) FROM chirps');
    }
}
