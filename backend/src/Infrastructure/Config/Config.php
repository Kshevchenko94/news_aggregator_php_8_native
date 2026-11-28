<?php
declare(strict_types=1);

namespace App\Infrastructure\Config;

final readonly class Config
{
    /**
     * @param array{host: string, port: int, name: string, user: string, pass: string, charset: string} $db
     * @param array{host: string, port: int} $memcached
     * @param array{ttl_list: int, ttl_categories: int, ttl_media: int} $cache
     * @param array{feed_url: string, timeout: int} $rss
     * @param array{channel: string, path: string, level: string} $log
     */
    public function __construct(
        public array $db,
        public array $memcached,
        public array $cache,
        public array $rss,
        public array $log,
    ) {}

    public static function fromEnv(): self
    {
        return new self(
            db: [
                'host' => $_ENV['DB_HOST'] ?? 'db',
                'port' => (int) ($_ENV['DB_PORT'] ?? 3306),
                'name' => $_ENV['DB_NAME'] ?? 'news_aggregator',
                'user' => $_ENV['DB_USER'] ?? 'news_user',
                'pass' => $_ENV['DB_PASS'] ?? 'news_password',
                'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4',
            ],
            memcached: [
                'host' => $_ENV['MEMCACHED_HOST'] ?? 'memcached',
                'port' => (int) ($_ENV['MEMCACHED_PORT'] ?? 11211),
            ],
            cache: [
                'ttl_list' => (int) ($_ENV['CACHE_TTL_LIST'] ?? 300),
                'ttl_categories' => (int) ($_ENV['CACHE_TTL_CATEGORIES'] ?? 1800),
                'ttl_media' => 600,
            ],
            rss: [
                'feed_url' => $_ENV['RSS_FEED_URL'] ?? 'https://ria.ru/export/rss2/archive/index.xml',
                'timeout' => (int) ($_ENV['RSS_TIMEOUT'] ?? 15),
            ],
            log: [
                'channel' => $_ENV['LOG_CHANNEL'] ?? 'file',
                'path' => $_ENV['LOG_PATH'] ?? '/var/www/backend/var/log/app.log',
                'level' => $_ENV['LOG_LEVEL'] ?? 'info',
            ],
        );
    }
}
