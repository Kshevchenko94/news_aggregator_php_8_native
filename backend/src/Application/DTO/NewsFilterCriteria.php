<?php
declare(strict_types=1);

namespace App\Application\DTO;

final readonly class NewsFilterCriteria
{
    public function __construct(
        public ?string $category = null,
        public ?string $dateFrom = null,
        public ?string $dateTo = null,
        public int $limit = 20,
        public int $offset = 0,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            category: $data['category'] ?? null,
            dateFrom: $data['date_from'] ?? null,
            dateTo: $data['date_to'] ?? null,
            limit: max(1, min(100, (int) ($data['limit'] ?? 20))),
            offset: max(0, (int) ($data['offset'] ?? 0)),
        );
    }
}
