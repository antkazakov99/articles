<?php

declare(strict_types=1);

namespace Articles\Model;

final class Category
{
    public function __construct(
        public readonly int $id,
        public readonly string $slug,
        public readonly string $name,
        public readonly string $description
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            slug: $row['slug'],
            name: $row['name'],
            description: $row['description']
        );
    }
}
