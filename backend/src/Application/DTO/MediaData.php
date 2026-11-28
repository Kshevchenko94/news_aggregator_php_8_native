<?php
declare(strict_types=1);

namespace App\Application\DTO;

final readonly class MediaData
{
    public function __construct(
        public string $url,
        public string $type,
    ) {}
}
