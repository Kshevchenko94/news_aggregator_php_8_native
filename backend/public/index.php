<?php
declare(strict_types=1);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../vendor/autoload.php';

use App\Infrastructure\Di\Container;
use App\Infrastructure\Logging\FileLogger;
use App\Presentation\Controller\CategoryController;
use App\Presentation\Controller\NewsController;
use App\Presentation\Http\Request;
use App\Presentation\Http\Response;
use App\Presentation\Http\Router;

$container = Container::get();
$config = $container->getConfig();

$logger = new FileLogger($config->log['path']);
$request = Request::createFromGlobals();

$router = new Router($logger);

$router->get('/api/news', function (Request $request) use ($container) {
    return new NewsController($container)->index($request);
});

$router->get('/api/categories', function (Request $request) use ($container) {
    return new CategoryController($container)->index($request);
});

$router->get('/api/', function () {
    return Response::json([
        'endpoints' => [
            'GET /news' => 'Список новостей',
            'GET /categories' => 'Список категорий',
        ],
    ]);
});

try {
    $response = $router->dispatch($request);
    $response->send();
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'error' => 'Internal Server Error',
        'message' => $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
}
