<?php
declare(strict_types=1);

namespace App\Presentation\Dto;

final readonly class ErrorResponseDto
{
    /**
     * @param array<string> $details
     */
    public function __construct(
        public string $error,
        public ?array $details = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $result = ['error' => $this->error];
        if ($this->details !== null) {
            $result['details'] = $this->details;
        }
        return $result;
    }
}
