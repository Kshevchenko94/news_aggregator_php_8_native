<?php
declare(strict_types=1);

namespace Tests\Integration;

use App\Infrastructure\Di\Container;
use App\Presentation\Http\Request;
use App\Presentation\Http\Response;
use App\Presentation\Http\Router;
use JsonException;
use PHPUnit\Framework\TestCase;
use RuntimeException;

abstract class AbstractApiTestCase extends TestCase
{
    protected Container $container;
    protected Router $router;

    protected function setUp(): void
    {
        parent::setUp();

        $this->container = Container::get();
        $this->router = new Router();

        $this->registerRoutes();
    }

    abstract protected function registerRoutes(): void;

    /**
     * @param array<string, string> $query
     */
    protected function get(string $uri, array $query = []): Response
    {
        $request = new Request(
            method: 'GET',
            uri: $uri,
            query: $query,
            body: [],
        );

        return $this->router->dispatch($request);
    }

    protected function assertResponseOk(Response $response): void
    {
        $this->assertSame(200, $response->getStatusCode());
    }

    protected function assertResponseNotFound(Response $response): void
    {
        $this->assertSame(404, $response->getStatusCode());
    }

    protected function assertResponseBadRequest(Response $response): void
    {
        $this->assertSame(400, $response->getStatusCode());
    }

    /**
     * @return array<string, mixed>
     * @throws JsonException
     */
    protected function getJson(Response $response): array
    {
        $body = $response->getBody();

        if (is_array($body)) {
            return $body;
        }

        if (is_string($body)) {
            return json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        }

        throw new RuntimeException('Response body is neither array nor string');
    }
}
