<?php

declare(strict_types=1);

namespace Articles\Repository;

use Articles\Database;
use Articles\Model\Category;

final class CategoryRepository
{
    public function __construct(
        private readonly Database $db,
    ) {}

    public function getById(int $id): ?Category
    {
        $query = <<<'SQL'
            SELECT id, slug, name, description
            FROM categories
            WHERE id = :id
        SQL;

        $row = $this->db->fetchOne(
            $query,
            ['id' => $id]
        );

        return $row !== null ? Category::fromRow($row) : null;
    }

    public function getBySlug(string $slug): ?Category
    {
        $query = <<<'SQL'
            SELECT id, slug, name, description
            FROM categories
            WHERE slug = :slug
        SQL;

        $row = $this->db->fetchOne(
            $query,
            ['slug' => $slug]
        );

        return $row !== null ? Category::fromRow($row) : null;
    }

    /**
     * @return Category[]
     */
    public function getAll(): array
    {
        $query = <<<'SQL'
            SELECT id, slug, name, description
            FROM categories
            ORDER BY id ASC
        SQL;

        $rows = $this->db->fetchAll($query);

        return array_map(Category::fromRow(...), $rows);
    }

    /**
     * @return Category[]
     */
    public function getAllWithArticles(): array
    {
        $query = <<<'SQL'
            SELECT categories.id, categories.slug, categories.name, categories.description
            FROM categories
            WHERE EXISTS (
                SELECT 1
                FROM articles_categories
                WHERE articles_categories.category_id = categories.id
            )
            ORDER BY categories.id ASC
        SQL;

        $rows = $this->db->fetchAll($query);

        return array_map(Category::fromRow(...), $rows);
    }

    /**
     * @return Category[]
     */
    public function getByArticleId(int $articleId): array
    {
        $query = <<<'SQL'
            SELECT categories.id, categories.slug, categories.name, categories.description
            FROM categories
            INNER JOIN articles_categories ON articles_categories.category_id = categories.id
            WHERE articles_categories.article_id = :article_id
            ORDER BY categories.name ASC
        SQL;

        $rows = $this->db->fetchAll($query, ['article_id' => $articleId]);

        return array_map(Category::fromRow(...), $rows);
    }

    public function create(string $slug, string $name, string $description): int
    {
        $query = <<<'SQL'
            INSERT INTO categories (slug, name, description)
            VALUES (:slug, :name, :description)
        SQL;

        $this->db->execute(
            $query,
            [
                'slug' => $slug,
                'name' => $name,
                'description' => $description,
            ]
        );

        return $this->db->lastInsertId();
    }

    public function update(int $id, string $slug, string $name, string $description): bool
    {
        $query = <<<'SQL'
            UPDATE categories
            SET slug = :slug,
                name = :name,
                description = :description
            WHERE id = :id
        SQL;

        $affected = $this->db->execute(
            $query,
            [
                'id' => $id,
                'slug' => $slug,
                'name' => $name,
                'description' => $description,
            ]
        );

        return $affected > 0;
    }
}
