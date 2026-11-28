<?php
declare(strict_types=1);

namespace Tests\Integration;

use App\Presentation\Controller\NewsController;
use App\Presentation\Http\Request;
use JsonException;

final class NewsApiTest extends AbstractApiTestCase
{
    protected function registerRoutes(): void
    {
        $this->router->get('/api/news', function (Request $request) {
            return new NewsController($this->container)->index($request);
        });
    }

    /**
     * @throws JsonException
     */
    public function testGetNewsList(): void
    {
        $response = $this->get('/api/news');

        $this->assertResponseOk($response);

        $data = $this->getJson($response);

        $this->assertArrayHasKey('news', $data);
        $this->assertArrayHasKey('pagination', $data);
        $this->assertIsArray($data['news']);
        $this->assertArrayHasKey('total', $data['pagination']);
        $this->assertArrayHasKey('per_page', $data['pagination']);
        $this->assertArrayHasKey('current_page', $data['pagination']);
        $this->assertArrayHasKey('total_pages', $data['pagination']);
    }

    /**
     * @throws JsonException
     */
    public function testGetNewsWithPagination(): void
    {
        $response = $this->get('/api/news', [
            'limit' => '5',
            'offset' => '0',
        ]);

        $this->assertResponseOk($response);

        $data = $this->getJson($response);

        $this->assertLessThanOrEqual(5, count($data['news']));
        $this->assertSame(5, $data['pagination']['per_page']);
        $this->assertSame(1, $data['pagination']['current_page']);
    }

    /**
     * @throws JsonException
     */
    public function testGetNewsWithInvalidLimit(): void
    {
        $response = $this->get('/api/news', [
            'limit' => '999',
        ]);

        $this->assertResponseBadRequest($response);

        $data = $this->getJson($response);

        $this->assertArrayHasKey('error', $data);
    }

    public function testGetNewsWithInvalidDateFormat(): void
    {
        $response = $this->get('/api/news', [
            'date_from' => 'invalid-date',
        ]);

        $this->assertResponseBadRequest($response);
    }

    /**
     * @throws JsonException
     */
    public function testGetNewsWithCategoryFilter(): void
    {
        $response = $this->get('/api/news', [
            'category' => 'Политика',
        ]);

        $this->assertResponseOk($response);

        $data = $this->getJson($response);

        foreach ($data['news'] as $news) {
            $this->assertSame('Политика', $news['category']);
        }
    }

    /**
     * @throws JsonException
     */
    public function testGetNewsWithDateRange(): void
    {
        $response = $this->get('/api/news', [
            'date_from' => '2026-01-01',
            'date_to' => '2026-12-31',
        ]);

        $this->assertResponseOk($response);

        $data = $this->getJson($response);

        foreach ($data['news'] as $news) {
            $pubDate = $news['pub_date'];
            $this->assertGreaterThanOrEqual('2026-01-01', $pubDate);
            $this->assertLessThanOrEqual('2026-12-31 23:59:59', $pubDate);
        }
    }

    /**
     * @throws JsonException
     */
    public function testNewsItemStructure(): void
    {
        $response = $this->get('/api/news', ['limit' => '1']);

        $this->assertResponseOk($response);

        $data = $this->getJson($response);

        if (!empty($data['news'])) {
            $news = $data['news'][0];

            $this->assertArrayHasKey('id', $news);
            $this->assertArrayHasKey('guid', $news);
            $this->assertArrayHasKey('title', $news);
            $this->assertArrayHasKey('description', $news);
            $this->assertArrayHasKey('link', $news);
            $this->assertArrayHasKey('category', $news);
            $this->assertArrayHasKey('pub_date', $news);
            $this->assertArrayHasKey('created_at', $news);
            $this->assertArrayHasKey('image', $news);
        }
    }
}
