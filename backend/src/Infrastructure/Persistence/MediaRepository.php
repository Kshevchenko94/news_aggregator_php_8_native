<?php
declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Entity\Media;
use App\Domain\Repository\MediaRepositoryInterface;
use PDO;
use Throwable;

final class MediaRepository implements MediaRepositoryInterface
{
    private const int BATCH_SIZE = 500;

    public function __construct(private readonly PDO $pdo) {}

    /**
     * @throws Throwable
     */
    public function saveBatch(array $mediaList): int
    {
        if (empty($mediaList)) {
            return 0;
        }

        $inserted = 0;
        foreach (array_chunk($mediaList, self::BATCH_SIZE) as $chunk) {
            $inserted += $this->insertChunk($chunk);
        }
        return $inserted;
    }

    /** @param list<Media> $chunk
     * @throws Throwable
     */
    private function insertChunk(array $chunk): int
    {
        $ownsTransaction = !$this->pdo->inTransaction();
        if ($ownsTransaction) {
            $this->pdo->beginTransaction();
        }

        try {
            $rows = [];
            $params = [];
            foreach ($chunk as $m) {
                $rows[] = '(?, ?, ?)';
                array_push($params, $m->url, $m->type, $m->newsId);
            }

            $sql = "INSERT INTO media_news (url, type, news_id) VALUES " . implode(',', $rows);
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            if ($ownsTransaction) {
                $this->pdo->commit();
            }
            return $stmt->rowCount();
        } catch (Throwable $e) {
            if ($ownsTransaction) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
}
