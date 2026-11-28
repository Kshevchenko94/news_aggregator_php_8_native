<?php
declare(strict_types=1);

namespace App\Domain\Entity;

final readonly class Channel
{
    public function __construct(
        public string $title,
        public string $link,
        public string $language,
        public string $copyright,
        public ?int $id = null,
    ) {}
}
