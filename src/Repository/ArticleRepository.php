<?php

declare(strict_types=1);

namespace Articles\Repository;

use Articles\Database;
use Articles\Model\Article;

final class ArticleRepository
{
    public function __construct(
        private readonly Database $db,
    ) {}

    public function getById(int $id): ?Article
    {
        $query = <<<'SQL'
            SELECT id, slug, name, description, content, views, created_at, cover_path 
            FROM articles 
            WHERE id = :id
        SQL;

        $row = $this->db->fetchOne(
            $query,
            ['id' => $id]
        );

        return $row !== null ? Article::fromRow($row) : null;
    }

    public function getBySlug(string $slug): ?Article
    {
        $query = <<<'SQL'
            SELECT id, slug, name, description, content, views, created_at, cover_path
            FROM articles
            WHERE slug = :slug
        SQL;

        $row = $this->db->fetchOne(
            $query,
            ['slug' => $slug]
        );

        return $row !== null ? Article::fromRow($row) : null;
    }

    /**
     * @return Article[]
     */
    public function getAll(): array
    {
        $query = <<<'SQL'
            SELECT id, slug, name, description, content, views, created_at, cover_path
            FROM articles
            ORDER BY created_at DESC, id DESC
        SQL;

        $rows = $this->db->fetchAll($query);

        return array_map(Article::fromRow(...), $rows);
    }

    public function create(
        string $slug,
        string $name,
        string $description,
        string $content,
        int $views = 0,
        ?string $createdAt = null,
        ?string $coverPath = null
    ): int {
        $query = <<<'SQL'
            INSERT INTO articles (slug, name, description, content, views, created_at, cover_path)
            VALUES (:slug, :name, :description, :content, :views, COALESCE(:created_at, CURRENT_TIMESTAMP), :cover_path)
        SQL;

        $this->db->execute(
            $query,
            [
                'slug' => $slug,
                'name' => $name,
                'description' => $description,
                'content' => $content,
                'views' => $views,
                'created_at' => $createdAt,
                'cover_path' => $coverPath,
            ]
        );

        return $this->db->lastInsertId();
    }

    public function update(
        int $id,
        string $slug,
        string $name,
        string $description,
        string $content,
        ?string $coverPath = null
    ): bool {
        $query = <<<'SQL'
            UPDATE articles
            SET slug = :slug,
                name = :name,
                description = :description,
                content = :content,
                cover_path = :cover_path
            WHERE id = :id
        SQL;

        $affected = $this->db->execute(
            $query,
            [
                'id' => $id,
                'slug' => $slug,
                'name' => $name,
                'description' => $description,
                'content' => $content,
                'cover_path' => $coverPath,
            ]
        );

        return $affected > 0;
    }
}
