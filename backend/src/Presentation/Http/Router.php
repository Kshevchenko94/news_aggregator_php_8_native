<?php
declare(strict_types=1);

namespace App\Presentation\Http;

use App\Application\Service\LoggerInterface;
use App\Presentation\Dto\ErrorResponseDto;
use Throwable;

final class Router
{
    /**
     * @var array<string, array<string, callable>>
     */
    private array $routes = [];
    private ?LoggerInterface $logger;

    public function __construct(?LoggerInterface $logger = null)
    {
        $this->logger = $logger;
    }

    public function get(string $path, callable $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function dispatch(Request $request): Response
    {
        $method = $request->method;
        $uri = $request->uri;
        $startTime = microtime(true);

        if (!isset($this->routes[$method][$uri])) {
            $this->log('warn', "Route not found: $method $uri");
            $errorDto = new ErrorResponseDto('Not Found');
            return Response::json($errorDto->toArray(), 404);
        }

        try {
            $handler = $this->routes[$method][$uri];
            $result = $handler($request);

            $response = $result instanceof Response ? $result : Response::json($result);

            $duration = round((microtime(true) - $startTime) * 1000, 2);
            $this->log('info', "$method $uri", [
                'status' => $response->getStatusCode(),
                'duration_ms' => $duration,
            ]);

            return $response;
        } catch (Throwable $e) {
            $duration = round((microtime(true) - $startTime) * 1000, 2);
            $this->log('error', "$method $uri failed: {$e->getMessage()}", [
                'duration_ms' => $duration,
                'trace' => $e->getTraceAsString(),
            ]);

            $errorDto = new ErrorResponseDto('Internal Server Error');
            return Response::json($errorDto->toArray(), 500);
        }
    }

    /**
     * @param array<string, mixed> $context
     */
    private function log(string $level, string $message, array $context = []): void
    {
        $this->logger?->$level($message, $context);
    }
}
