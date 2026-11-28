<?php
declare(strict_types=1);

namespace Tests\Integration;

use App\Presentation\Controller\CategoryController;
use App\Presentation\Http\Request;
use JsonException;

final class CategoriesApiTest extends AbstractApiTestCase
{
    protected function registerRoutes(): void
    {
        $this->router->get('/api/categories', function (Request $request) {
            return new CategoryController($this->container)->index($request);
        });
    }

    /**
     * @throws JsonException
     */
    public function testGetCategories(): void
    {
        $response = $this->get('/api/categories');

        $this->assertResponseOk($response);

        $data = $this->getJson($response);

        $this->assertArrayHasKey('categories', $data);
        $this->assertIsArray($data['categories']);
    }

    /**
     * @throws JsonException
     */
    public function testCategoriesAreStrings(): void
    {
        $response = $this->get('/api/categories');

        $this->assertResponseOk($response);

        $data = $this->getJson($response);

        foreach ($data['categories'] as $category) {
            $this->assertIsString($category);
        }
    }
}
