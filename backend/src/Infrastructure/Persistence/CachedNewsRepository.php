<?php
declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\DTO\NewsFilterCriteria;
use App\Domain\Repository\NewsRepositoryInterface;
use App\Infrastructure\Cache\MemcachedCache;

final class CachedNewsRepository implements NewsRepositoryInterface
{
    private const int TTL_LIST = 300;
    private const int TTL_CATEGORIES = 1800;

    public function __construct(
        private readonly NewsRepositoryInterface $inner,
        private readonly MemcachedCache $cache,
    ) {}

    public function saveBatch(array $newsList): array
    {
        $ids = $this->inner->saveBatch($newsList);
        if (!empty($ids)) {
            $this->cache->delete('categories');
        }
        return $ids;
    }

    public function exists(string $guid): bool
    {
        return $this->inner->exists($guid);
    }

    public function findFiltered(NewsFilterCriteria $criteria): array
    {
        $key = 'news:list:' . md5(serialize($criteria));
        return $this->cache->remember(
            $key,
            self::TTL_LIST,
            fn () => $this->inner->findFiltered($criteria),
        );
    }

    public function getTotalCount(NewsFilterCriteria $criteria): int
    {
        $key = 'news:count:' . md5(serialize($criteria));
        return $this->cache->remember(
            $key,
            self::TTL_LIST,
            fn () => $this->inner->getTotalCount($criteria),
        );
    }

    public function getCategories(): array
    {
        return $this->cache->remember(
            'categories',
            self::TTL_CATEGORIES,
            fn () => $this->inner->getCategories(),
        );
    }
}
