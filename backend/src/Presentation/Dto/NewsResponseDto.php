<?php
declare(strict_types=1);

namespace App\Presentation\Dto;

use App\Domain\Entity\News;

final readonly class NewsResponseDto
{
    public function __construct(
        public int $id,
        public string $guid,
        public string $title,
        public string $description,
        public string $link,
        public string $category,
        public string $pubDate,
        public string $createdAt,
        public ?string $image,
    ) {}

    public static function fromEntity(News $news): self
    {
        return new self(
            id: $news->id,
            guid: $news->guid,
            title: $news->title,
            description: $news->description,
            link: $news->link,
            category: $news->category,
            pubDate: $news->pubDate->format('Y-m-d H:i:s'),
            createdAt: $news->createdAt?->format('Y-m-d H:i:s') ?? '',
            image: $news->image,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'guid' => $this->guid,
            'title' => $this->title,
            'description' => $this->description,
            'link' => $this->link,
            'category' => $this->category,
            'pub_date' => $this->pubDate,
            'created_at' => $this->createdAt,
            'image' => $this->image,
        ];
    }
}
