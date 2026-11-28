<?php
declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Entity\Channel;
use App\Domain\Repository\ChannelRepositoryInterface;
use PDO;

final readonly class ChannelRepository implements ChannelRepositoryInterface
{
    public function __construct(private PDO $pdo) {}

    public function save(Channel $channel): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO channels (title, link, language, copyright)
             VALUES (:title, :link, :language, :copyright)
             ON DUPLICATE KEY UPDATE title = VALUES(title)'
        );
        $stmt->execute([
            'title' => $channel->title,
            'link' => $channel->link,
            'language' => $channel->language,
            'copyright' => $channel->copyright,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findByLink(string $link): ?Channel
    {
        $stmt = $this->pdo->prepare('SELECT * FROM channels WHERE link = ? LIMIT 1');
        $stmt->execute([$link]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new Channel(
            title: (string)$row['title'],
            link: (string)$row['link'],
            language: (string)$row['language'],
            copyright: (string)$row['copyright'],
            id: (int)$row['id'],
        );
    }
}
