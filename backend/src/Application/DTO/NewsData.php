<?php
declare(strict_types=1);

namespace App\Application\DTO;

use DateTimeImmutable;

final readonly class NewsData
{
    public function __construct(
        public string $guid,
        public string $title,
        public string $description,
        public string $link,
        public string $category,
        public DateTimeImmutable $pubDate,
    ) {}
}
