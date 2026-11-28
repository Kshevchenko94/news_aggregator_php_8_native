<?php
declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Channel;

interface ChannelRepositoryInterface
{
    public function save(Channel $channel): int;

    public function findByLink(string $link): ?Channel;
}
