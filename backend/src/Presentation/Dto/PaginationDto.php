<?php
declare(strict_types=1);

namespace App\Presentation\Dto;

final readonly class PaginationDto
{
    public function __construct(
        public int $total,
        public int $perPage,
        public int $currentPage,
        public int $totalPages,
        public ?string $prevUrl,
        public ?string $nextUrl,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'total' => $this->total,
            'per_page' => $this->perPage,
            'current_page' => $this->currentPage,
            'total_pages' => $this->totalPages,
            'prev' => $this->prevUrl,
            'next' => $this->nextUrl,
        ];
    }
}
