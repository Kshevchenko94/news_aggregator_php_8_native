<?php
declare(strict_types=1);

namespace App\Infrastructure\External;

use App\Application\DTO\ChannelData;
use App\Application\DTO\MediaData;
use App\Application\DTO\NewsData;
use DateTimeImmutable;
use Exception;
use Generator;
use RuntimeException;
use SimpleXMLElement;

final readonly class RssFetcher
{
    public function __construct(private int $timeout = 15) {}

    /**
     * @return array{channel: ChannelData, news: Generator<array{news: NewsData, media: ?MediaData}>}
     * @throws Exception
     */
    public function fetch(string $url): array
    {
        $xml = $this->loadXml($url);

        $channel = new ChannelData(
            title: trim((string) $xml->channel->title),
            link: trim((string) $xml->channel->link),
            language: trim((string) $xml->channel->language),
            copyright: trim((string) $xml->channel->copyright),
        );

        return [
            'channel' => $channel,
            'news' => $this->parseNews($xml),
        ];
    }

    /**
     * @return Generator<array{news: NewsData, media: ?MediaData}>
     */
    private function parseNews(SimpleXMLElement $xml): Generator
    {
        foreach ($xml->channel->item as $item) {
            $pubDate = DateTimeImmutable::createFromFormat(
                'D, d M Y H:i:s O',
                trim((string) $item->pubDate),
            ) ?: new DateTimeImmutable();

            yield [
                'news' => new NewsData(
                    guid: trim((string) ($item->guid ?: $item->link)),
                    title: trim((string) $item->title),
                    description: trim((string) $item->description),
                    link: trim((string) $item->link),
                    category: trim((string) ($item->category ?: 'Без категории')),
                    pubDate: $pubDate,
                ),
                'media' => $this->parseEnclosure($item),
            ];
        }
    }

    private function parseEnclosure(SimpleXMLElement $item): ?MediaData
    {
        if (!isset($item->enclosure)) {
            return null;
        }

        $attrs = $item->enclosure->attributes();
        $url = isset($attrs['url']) ? trim((string) $attrs['url']) : null;
        $type = isset($attrs['type']) ? trim((string) $attrs['type']) : null;

        if ($url === null || $type === null) {
            return null;
        }

        return new MediaData(url: $url, type: $type);
    }

    /**
     * @throws Exception
     */
    private function loadXml(string $url): SimpleXMLElement
    {
        $context = stream_context_create([
            'http' => [
                'timeout' => $this->timeout,
                'user_agent' => 'NewsAggregator/1.0',
            ],
        ]);

        $xmlString = @file_get_contents($url, false, $context);

        if ($xmlString === false) {
            throw new RuntimeException("Не удалось загрузить RSS: $url");
        }

        return new SimpleXMLElement($xmlString);
    }
}
