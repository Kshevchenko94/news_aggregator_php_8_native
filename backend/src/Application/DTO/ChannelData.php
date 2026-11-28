<?php
declare(strict_types=1);

namespace App\Application\DTO;

final readonly class ChannelData
{
    public function __construct(
        public string $title,
        public string $link,
        public string $language,
        public string $copyright,
    ) {}
}
