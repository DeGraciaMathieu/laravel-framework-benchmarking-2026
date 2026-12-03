<?php

namespace App\Data;

use JsonSerializable;

/**
 * Serializes to the same JSON as Laravel's LengthAwarePaginator, which the k6
 * preflight relies on to follow pagination links.
 */
final readonly class Page implements JsonSerializable
{
    public function __construct(
        public array $items,
        public int $total,
        public int $perPage,
        public int $currentPage,
        public string $path,
    ) {}

    public function jsonSerialize(): array
    {
        $lastPage = max((int) ceil($this->total / $this->perPage), 1);
        $hasItems = $this->items !== [];
        $from = ($this->currentPage - 1) * $this->perPage + 1;

        return [
            'current_page' => $this->currentPage,
            'data' => $this->items,
            'first_page_url' => $this->url(1),
            'from' => $hasItems ? $from : null,
            'last_page' => $lastPage,
            'last_page_url' => $this->url($lastPage),
            'links' => $this->links($lastPage),
            'next_page_url' => $this->nextPageUrl($lastPage),
            'path' => $this->path,
            'per_page' => $this->perPage,
            'prev_page_url' => $this->previousPageUrl(),
            'to' => $hasItems ? $from + count($this->items) - 1 : null,
            'total' => $this->total,
        ];
    }

    /**
     * Lists every page, like Laravel's URL window does below 14 pages. The
     * benchmark dataset has 4 pages, so the "..." slider is never needed.
     */
    private function links(int $lastPage): array
    {
        $links = [[
            'url' => $this->previousPageUrl(),
            'label' => '&laquo; Previous',
            'page' => $this->currentPage > 1 ? $this->currentPage - 1 : null,
            'active' => false,
        ]];

        for ($page = 1; $page <= $lastPage; $page++) {
            $links[] = [
                'url' => $this->url($page),
                'label' => (string) $page,
                'page' => $page,
                'active' => $page === $this->currentPage,
            ];
        }

        $links[] = [
            'url' => $this->nextPageUrl($lastPage),
            'label' => 'Next &raquo;',
            'page' => $this->currentPage < $lastPage ? $this->currentPage + 1 : null,
            'active' => false,
        ];

        return $links;
    }

    private function previousPageUrl(): ?string
    {
        return $this->currentPage > 1 ? $this->url($this->currentPage - 1) : null;
    }

    private function nextPageUrl(int $lastPage): ?string
    {
        return $this->currentPage < $lastPage ? $this->url($this->currentPage + 1) : null;
    }

    private function url(int $page): string
    {
        return $this->path.'?page='.$page;
    }
}
