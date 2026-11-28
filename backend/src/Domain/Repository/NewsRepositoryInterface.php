<?php
declare(strict_types=1);

namespace App\Domain\Repository;

use App\Application\DTO\NewsFilterCriteria;
use App\Domain\Entity\News;

interface NewsRepositoryInterface
{
    /**
     * Пакетное сохранение новостей.
     *
     * @param list<News> $newsList
     * @return array<string, int> guid => news_id вставленных записей
     */
    public function saveBatch(array $newsList): array;

    public function exists(string $guid): bool;

    /** @return list<News> */
    public function findFiltered(NewsFilterCriteria $criteria): array;

    public function getTotalCount(NewsFilterCriteria $criteria): int;

    /** @return list<string> */
    public function getCategories(): array;
}
