<?php
declare(strict_types=1);

namespace App\Application\UseCase;

use App\Application\Service\TransactionManagerInterface;
use App\Domain\Entity\Channel;
use App\Domain\Entity\Media;
use App\Domain\Entity\News;
use App\Domain\Repository\ChannelRepositoryInterface;
use App\Domain\Repository\MediaRepositoryInterface;
use App\Domain\Repository\NewsRepositoryInterface;
use App\Infrastructure\External\RssFetcher;
use Throwable;

final readonly class SyncRssNewsUseCase
{
    public function __construct(
        private NewsRepositoryInterface $newsRepository,
        private ChannelRepositoryInterface $channelRepository,
        private MediaRepositoryInterface $mediaRepository,
        private RssFetcher $fetcher,
        private TransactionManagerInterface $transactionManager,
    ) {}

    /**
     * @throws Throwable
     *
     * @return array{channel: string, total: int, new: int, media: int}
     */
    public function execute(string $rssUrl): array
    {
        $this->transactionManager->beginTransaction();

        try {
            $data = $this->fetcher->fetch($rssUrl);
            $channelData = $data['channel'];

            $existing = $this->channelRepository->findByLink($channelData->link);
            $channelId = $existing->id
                ?? $this->channelRepository->save(new Channel(
                    title: $channelData->title,
                    link: $channelData->link,
                    language: $channelData->language,
                    copyright: $channelData->copyright,
                ));

            $newsList = [];
            $mediaMap = [];
            $total = 0;

            foreach ($data['news'] as $pair) {
                $total++;
                $newsList[] = new News(
                    channelId: $channelId,
                    guid: $pair['news']->guid,
                    title: $pair['news']->title,
                    description: $pair['news']->description,
                    link: $pair['news']->link,
                    category: $pair['news']->category,
                    pubDate: $pair['news']->pubDate,
                );

                if ($pair['media'] !== null) {
                    $mediaMap[$pair['news']->guid] = $pair['media'];
                }
            }

            $insertedIds = $this->newsRepository->saveBatch($newsList);

            $mediaList = [];
            foreach ($insertedIds as $guid => $newsId) {
                if (isset($mediaMap[$guid])) {
                    $mediaList[] = new Media(
                        url: $mediaMap[$guid]->url,
                        type: $mediaMap[$guid]->type,
                        newsId: $newsId,
                    );
                }
            }

            if (!empty($mediaList)) {
                $this->mediaRepository->saveBatch($mediaList);
            }

            $this->transactionManager->commit();

            return [
                'channel' => $channelData->title,
                'total' => $total,
                'new' => count($insertedIds),
                'media' => count($mediaList),
            ];
        } catch (Throwable $e) {
            $this->transactionManager->rollBack();
            throw $e;
        }
    }
}
