<?php

declare(strict_types=1);

namespace Articles\Model;

use DateTimeImmutable;

final class Article
{
    public function __construct(
        public readonly int $id,
        public readonly string $slug,
        public readonly string $name,
        public readonly string $description,
        public readonly string $content,
        public readonly int $views,
        public readonly DateTimeImmutable $createdAt,
        public readonly ?string $coverPath,
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            slug: $row['slug'],
            name: $row['name'],
            description: $row['description'],
            content: $row['content'],
            views: (int) $row['views'],
            createdAt: new DateTimeImmutable($row['created_at']),
            coverPath: $row['cover_path'] ?? null,
        );
    }
}
