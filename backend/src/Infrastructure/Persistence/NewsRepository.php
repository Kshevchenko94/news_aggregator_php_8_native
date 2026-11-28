<?php
declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\DTO\NewsFilterCriteria;
use App\Domain\Entity\News;
use App\Domain\Repository\NewsRepositoryInterface;
use DateTimeImmutable;
use PDO;
use Throwable;

final class NewsRepository implements NewsRepositoryInterface
{
    private const int BATCH_SIZE = 500;

    public function __construct(private readonly PDO $pdo) {}

    /**
     * @throws Throwable
     */
    public function saveBatch(array $newsList): array
    {
        if (empty($newsList)) {
            return [];
        }

        $allIds = [];
        foreach (array_chunk($newsList, self::BATCH_SIZE) as $chunk) {
            $allIds = array_merge($allIds, $this->insertChunk($chunk));
        }
        return $allIds;
    }

    /**
     * @param list<News> $chunk
     * @return array<string, int> guid => news_id
     * @throws Throwable
     */
    private function insertChunk(array $chunk): array
    {
        // Проверяем существующие guid (без транзакции)
        $guids = array_map(fn(News $n) => $n->guid, $chunk);
        $placeholders = $guids
                |> count(...)
                |> (fn($x) => array_fill(0, $x, '?'))
                |> (fn($x) => implode(',', $x));
        $stmt = $this->pdo->prepare("SELECT guid FROM news WHERE guid IN ($placeholders)");
        $stmt->execute($guids);
        $existing = array_flip($stmt->fetchAll(PDO::FETCH_COLUMN));

        $new = array_values(array_filter($chunk, fn(News $n) => !isset($existing[$n->guid])));

        if (empty($new)) {
            return [];
        }

        $ownsTransaction = !$this->pdo->inTransaction();
        if ($ownsTransaction) {
            $this->pdo->beginTransaction();
        }

        try {
            $rows = [];
            $params = [];
            foreach ($new as $n) {
                $rows[] = '(?, ?, ?, ?, ?, ?, ?)';
                array_push(
                    $params,
                    $n->channelId,
                    $n->guid,
                    mb_substr($n->title, 0, 255),
                    $n->description,
                    $n->link,
                    mb_substr($n->category, 0, 100),
                    $n->pubDate->format('Y-m-d H:i:s'),
                );
            }

            $sql = "INSERT INTO news (channel_id, guid, title, description, link, category, pub_date) VALUES " . implode(',', $rows);
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            $firstId = (int) $this->pdo->lastInsertId();
            $ids = [];
            foreach ($new as $i => $news) {
                $ids[$news->guid] = $firstId + $i;
            }

            if ($ownsTransaction) {
                $this->pdo->commit();
            }
            return $ids;
        } catch (Throwable $e) {
            if ($ownsTransaction) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function exists(string $guid): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM news WHERE guid = ? LIMIT 1');
        $stmt->execute([$guid]);
        return (bool) $stmt->fetchColumn();
    }

    /**
     * @throws \DateMalformedStringException
     */
    public function findFiltered(NewsFilterCriteria $criteria): array
    {
        [$where, $params] = $this->buildWhere($criteria);

        $sql = "
        SELECT n.*, m.url AS media_url
        FROM news n
        LEFT JOIN (
            SELECT news_id, MIN(url) AS url
            FROM media_news
            GROUP BY news_id
        ) m ON n.id = m.news_id
        {$where}
        ORDER BY n.pub_date DESC
        LIMIT :lim OFFSET :off
    ";

        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':lim', $criteria->limit, PDO::PARAM_INT);
        $stmt->bindValue(':off', $criteria->offset, PDO::PARAM_INT);
        $stmt->execute();

        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[] = $this->hydrate($row);
        }
        return $result;
    }

    public function getTotalCount(NewsFilterCriteria $criteria): int
    {
        [$where, $params] = $this->buildWhere($criteria);
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM news {$where}");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function getCategories(): array
    {
        return $this->pdo
            ->query('SELECT DISTINCT category FROM news ORDER BY category')
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    /** @return array{0: string, 1: array<string, mixed>} */
    private function buildWhere(NewsFilterCriteria $criteria): array
    {
        $clauses = [];
        $params = [];

        if ($criteria->category !== null && $criteria->category !== '') {
            $clauses[] = 'category = :category';
            $params[':category'] = $criteria->category;
        }
        if ($criteria->dateFrom !== null && $criteria->dateFrom !== '') {
            $clauses[] = 'pub_date >= :from';
            $params[':from'] = $criteria->dateFrom . ' 00:00:00';
        }
        if ($criteria->dateTo !== null && $criteria->dateTo !== '') {
            $clauses[] = 'pub_date <= :to';
            $params[':to'] = $criteria->dateTo . ' 23:59:59';
        }

        $where = $clauses ? 'WHERE ' . implode(' AND ', $clauses) : '';
        return [$where, $params];
    }

    /** @param array<string, mixed> $row
     * @throws \DateMalformedStringException
     */
    private function hydrate(array $row): News
    {
        return new News(
            guid: (string)$row['guid'],
            title: (string)$row['title'],
            description: (string)$row['description'],
            link: (string)$row['link'],
            category: (string)$row['category'],
            pubDate: new DateTimeImmutable((string)$row['pub_date']),
            id: (int)$row['id'],
            channelId: (int)$row['channel_id'],
            createdAt: isset($row['created_at']) ? new DateTimeImmutable((string)$row['created_at']) : null,
            image: isset($row['media_url']) && $row['media_url'] !== '' ? (string)$row['media_url'] : null,
        );
    }
}
