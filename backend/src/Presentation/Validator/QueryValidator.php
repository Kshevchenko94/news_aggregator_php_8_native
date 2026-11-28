<?php
declare(strict_types=1);

namespace App\Presentation\Validator;

use DateTimeImmutable;
use Exception;
use InvalidArgumentException;

final class QueryValidator
{
    /**
     * @param array<string, mixed> $query
     * @return array{limit: int, offset: int, category: ?string, dateFrom: ?string, dateTo: ?string}
     * @throws InvalidArgumentException
     */
    public static function validateNewsList(array $query): array
    {
        $errors = [];

        $limit = self::parseInt($query['limit'] ?? '20', 1, 100, $errors, 'limit');
        $offset = self::parseInt($query['offset'] ?? '0', 0, PHP_INT_MAX, $errors, 'offset');
        $category = self::parseCategory($query['category'] ?? null, $errors);
        $dateFrom = isset($query['date_from']) ? self::parseDate($query['date_from'], $errors, 'date_from') : null;
        $dateTo = isset($query['date_to']) ? self::parseDate($query['date_to'], $errors, 'date_to') : null;

        if (!empty($errors)) {
            throw new InvalidArgumentException('Validation failed', 0, new Exception(implode('; ', $errors)));
        }

        return [
            'limit' => $limit,
            'offset' => $offset,
            'category' => $category,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ];
    }

    /**
     * @param array<string> $errors
     */
    private static function parseInt(mixed $value, int $min, int $max, array &$errors, string $field): int
    {
        if (!is_numeric($value)) {
            $errors[] = "$field must be numeric";
            return $min;
        }
        $int = (int) $value;
        if ($int < $min || $int > $max) {
            $errors[] = "$field must be between $min and $max";
            return $min;
        }
        return $int;
    }

    /**
     * @param array<string> $errors
     */
    private static function parseDate(mixed $value, array &$errors, string $field): ?string
    {
        $str = (string) $value;
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $str)) {
            $errors[] = "$field must be in format YYYY-MM-DD";
            return null;
        }
        $date = DateTimeImmutable::createFromFormat('Y-m-d', $str);
        if (!$date) {
            $errors[] = "$field is not a valid date";
            return null;
        }
        return $str;
    }

    /**
     * @param array<string> $errors
     */
    private static function parseCategory(mixed $value, array &$errors): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $str = (string) $value;
        $len = mb_strlen($str);

        if ($len < 1 || $len > 100) {
            $errors[] = 'category must be between 1 and 100 characters';
            return null;
        }

        return $str;
    }
}
