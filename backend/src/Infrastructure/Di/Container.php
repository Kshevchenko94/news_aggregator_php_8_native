<?php
declare(strict_types=1);

namespace App\Infrastructure\Di;

use App\Application\UseCase\SyncRssNewsUseCase;
use App\Domain\Repository\ChannelRepositoryInterface;
use App\Domain\Repository\MediaRepositoryInterface;
use App\Domain\Repository\NewsRepositoryInterface;
use App\Infrastructure\Cache\MemcachedCache;
use App\Infrastructure\Config\Config;
use App\Infrastructure\Database\ConnectionFactory;
use App\Infrastructure\External\RssFetcher;
use App\Infrastructure\Persistence\CachedNewsRepository;
use App\Infrastructure\Persistence\ChannelRepository;
use App\Infrastructure\Persistence\MediaRepository;
use App\Infrastructure\Persistence\NewsRepository;
use App\Infrastructure\Persistence\PdoTransactionManager;
use PDO;

final class Container
{
    private static ?self $instance = null;

    private readonly Config $config;
    private readonly PDO $pdo;
    private readonly MemcachedCache $cache;
    private readonly NewsRepositoryInterface $newsRepository;
    private readonly ChannelRepositoryInterface $channelRepository;
    private readonly MediaRepositoryInterface $mediaRepository;
    private readonly PdoTransactionManager $transactionManager;
    private readonly RssFetcher $rssFetcher;
    private readonly SyncRssNewsUseCase $syncRssUseCase;

    private function __construct()
    {
        $this->config = Config::fromEnv();
        $this->pdo = ConnectionFactory::create($this->config);
        $this->cache = new MemcachedCache($this->config);
        $this->rssFetcher = new RssFetcher($this->config->rss['timeout']);

        $newsRepo = new NewsRepository($this->pdo);
        $channelRepo = new ChannelRepository($this->pdo);
        $mediaRepo = new MediaRepository($this->pdo);

        $this->newsRepository = new CachedNewsRepository($newsRepo, $this->cache);
        $this->channelRepository = $channelRepo;
        $this->mediaRepository = $mediaRepo;
        $this->transactionManager = new PdoTransactionManager($this->pdo);

        $this->syncRssUseCase = new SyncRssNewsUseCase(
            $this->newsRepository,
            $this->channelRepository,
            $this->mediaRepository,
            $this->rssFetcher,
            $this->transactionManager,
        );
    }

    public static function get(): self
    {
        return self::$instance ??= new self();
    }

    public function getConfig(): Config
    {
        return $this->config;
    }

    public function getNewsRepository(): NewsRepositoryInterface
    {
        return $this->newsRepository;
    }

    public function getChannelRepository(): ChannelRepositoryInterface
    {
        return $this->channelRepository;
    }

    public function getSyncRssUseCase(): SyncRssNewsUseCase
    {
        return $this->syncRssUseCase;
    }
}
