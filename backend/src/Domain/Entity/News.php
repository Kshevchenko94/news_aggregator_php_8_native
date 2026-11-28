<?php
declare(strict_types=1);

namespace App\Domain\Entity;

use DateTimeImmutable;

final readonly class News
{
    public function __construct(
        public string $guid,
        public string $title,
        public string $description,
        public string $link,
        public string $category,
        public DateTimeImmutable $pubDate,
        public ?int $id = null,
        public ?int $channelId = null,
        public ?DateTimeImmutable $createdAt = null,
        public ?string $image = null,
    ) {}
}
