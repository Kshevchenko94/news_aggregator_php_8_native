<?php
declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Media;

interface MediaRepositoryInterface
{
    /** @param list<Media> $mediaList */
    public function saveBatch(array $mediaList): int;
}
