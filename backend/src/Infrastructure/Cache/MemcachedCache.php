<?php
declare(strict_types=1);

namespace App\Infrastructure\Cache;

use App\Infrastructure\Config\Config;
use Memcached;

final readonly class MemcachedCache
{
    private Memcached $mc;

    public function __construct(Config $config)
    {
        $this->mc = new Memcached();
        $this->mc->addServer($config->memcached['host'], $config->memcached['port']);
    }

    public function get(string $key): mixed
    {
        $value = $this->mc->get($key);
        return $this->mc->getResultCode() === Memcached::RES_SUCCESS ? $value : null;
    }

    public function set(string $key, mixed $value, int $ttl = 300): bool
    {
        return $this->mc->set($key, $value, $ttl);
    }

    public function delete(string $key): bool
    {
        return $this->mc->delete($key);
    }

    public function remember(string $key, int $ttl, callable $callback): mixed
    {
        $value = $this->get($key);
        if ($value !== null) {
            return $value;
        }
        $value = $callback();
        $this->set($key, $value, $ttl);
        return $value;
    }
}
