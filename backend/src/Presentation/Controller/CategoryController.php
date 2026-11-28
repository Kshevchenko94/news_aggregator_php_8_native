<?php
declare(strict_types=1);

namespace App\Presentation\Controller;

use App\Domain\Repository\NewsRepositoryInterface;
use App\Infrastructure\Di\Container;
use App\Presentation\Http\Request;
use App\Presentation\Http\Response;

final class CategoryController
{
    private NewsRepositoryInterface $newsRepository;

    public function __construct(Container $container)
    {
        $this->newsRepository = $container->getNewsRepository();
    }

    public function index(Request $request): Response
    {
        $categories = $this->newsRepository->getCategories();
        return Response::json(['categories' => $categories]);
    }
}
