<?php
declare(strict_types=1);

namespace App\Presentation\Controller;

use App\Application\DTO\NewsFilterCriteria;
use App\Domain\Repository\NewsRepositoryInterface;
use App\Infrastructure\Di\Container;
use App\Presentation\Dto\NewsListResponseDto;
use App\Presentation\Dto\NewsResponseDto;
use App\Presentation\Dto\PaginationDto;
use App\Presentation\Http\Request;
use App\Presentation\Http\Response;
use App\Presentation\Validator\QueryValidator;
use InvalidArgumentException;
use Throwable;

final class NewsController
{
    private NewsRepositoryInterface $newsRepository;

    public function __construct(Container $container)
    {
        $this->newsRepository = $container->getNewsRepository();
    }

    public function index(Request $request): Response
    {
        try {
            $validated = QueryValidator::validateNewsList($request->query);
        } catch (InvalidArgumentException $e) {
            return Response::json([
                'error' => 'Validation failed',
                'message' => $e->getMessage(),
                'query' => $request->query,
                'previous' => $e->getPrevious()?->getMessage(),
            ], 400);
        }

        try {
            $criteria = new NewsFilterCriteria(
                category: $validated['category'],
                dateFrom: $validated['dateFrom'],
                dateTo: $validated['dateTo'],
                limit: $validated['limit'],
                offset: $validated['offset'],
            );

            $news = $this->newsRepository->findFiltered($criteria);
            $total = $this->newsRepository->getTotalCount($criteria);

            $currentPage = (int) ceil($criteria->offset / $criteria->limit) + 1;
            $totalPages = (int) ceil($total / max(1, $criteria->limit));

            $queryParams = array_filter([
                'category' => $criteria->category,
                'date_from' => $criteria->dateFrom,
                'date_to' => $criteria->dateTo,
                'limit' => $criteria->limit,
            ]);

            $baseUrl = '/api/news' . ($queryParams ? '?' . http_build_query($queryParams) : '');

            $prevOffset = ($currentPage - 2) * $criteria->limit;
            $nextOffset = $currentPage * $criteria->limit;

            $pagination = new PaginationDto(
                total: $total,
                perPage: $criteria->limit,
                currentPage: $currentPage,
                totalPages: $totalPages,
                prevUrl: $currentPage > 1
                    ? $baseUrl . (str_contains($baseUrl, '?') ? '&' : '?') . 'offset=' . $prevOffset
                    : null,
                nextUrl: $currentPage < $totalPages
                    ? $baseUrl . (str_contains($baseUrl, '?') ? '&' : '?') . 'offset=' . $nextOffset
                    : null,
            );

            $newsDto = array_map(fn($n) => NewsResponseDto::fromEntity($n), $news);
            $response = new NewsListResponseDto($newsDto, $pagination);

            return Response::json($response->toArray());
        } catch (Throwable $e) {
            return Response::json([
                'error' => 'Internal error',
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    }
}
