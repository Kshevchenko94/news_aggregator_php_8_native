<?php
declare(strict_types=1);

namespace App\Presentation\Http;

final readonly class Response
{
    /**
     * @param array<string, string> $headers
     */
    public function __construct(
        private int   $statusCode,
        private array $headers,
        private mixed $body,
    ) {}

    public static function json(mixed $data, int $statusCode = 200): self
    {
        return new self(
            statusCode: $statusCode,
            headers: ['Content-Type' => 'application/json; charset=utf-8'],
            body: $data,
        );
    }

    public static function error(string $message, int $statusCode = 500): self
    {
        return self::json(['error' => $message], $statusCode);
    }

    public function send(): void
    {
        http_response_code($this->statusCode);
        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }
        echo json_encode($this->body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getBody(): mixed
    {
        return $this->body;
    }
}
