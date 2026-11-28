<?php
declare(strict_types=1);

namespace App\Presentation\Http;

final readonly class Request
{
    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed> $body
     */
    public function __construct(
        public string $method,
        public string $uri,
        public array  $query,
        public array  $body,
    ) {}

    public static function createFromGlobals(): self
    {
        return new self(
            method: $_SERVER['REQUEST_METHOD'],
            uri: parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH),
            query: $_GET,
            body: $_POST,
        );
    }

    public function getQuery(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }
}
