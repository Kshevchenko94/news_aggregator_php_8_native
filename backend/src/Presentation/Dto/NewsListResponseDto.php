<?php
declare(strict_types=1);

namespace App\Presentation\Dto;

final readonly class NewsListResponseDto
{
    /** @param list<NewsResponseDto> $news */
    public function __construct(
        public array $news,
        public PaginationDto $pagination,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'news' => array_map(fn(NewsResponseDto $n) => $n->toArray(), $this->news),
            'pagination' => $this->pagination->toArray(),
        ];
    }
}
