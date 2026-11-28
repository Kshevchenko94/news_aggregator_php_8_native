<?php
declare(strict_types=1);

namespace App\Domain\Entity;

final readonly class Media
{
    public function __construct(
        public string $url,
        public string $type,
        public int $newsId,
        public ?int $id = null,
    ) {}
}
