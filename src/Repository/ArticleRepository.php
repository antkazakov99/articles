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

    /**
     * @return array<int, Article[]>
     */
    public function getLatestPerCategory(int $limit = 3): array
    {
        $query = <<<'SQL'
            SELECT ranked.category_id,
                   ranked.id,
                   ranked.slug,
                   ranked.name,
                   ranked.description,
                   ranked.content,
                   ranked.views,
                   ranked.created_at,
                   ranked.cover_path
            FROM (
                SELECT articles_categories.category_id,
                       articles.id,
                       articles.slug,
                       articles.name,
                       articles.description,
                       articles.content,
                       articles.views,
                       articles.created_at,
                       articles.cover_path,
                       ROW_NUMBER() OVER (
                           PARTITION BY articles_categories.category_id
                           ORDER BY articles.created_at DESC, articles.id DESC
                       ) AS row_num
                FROM articles_categories
                INNER JOIN articles ON articles.id = articles_categories.article_id
            ) AS ranked
            WHERE ranked.row_num <= :limit
            ORDER BY ranked.category_id ASC, ranked.row_num ASC
        SQL;

        $rows = $this->db->fetchAll($query, ['limit' => $limit]);

        $grouped = [];
        foreach ($rows as $row) {
            $categoryId = (int) $row['category_id'];
            $grouped[$categoryId][] = Article::fromRow($row);
        }

        return $grouped;
    }

    public function incrementViews(int $articleId): void
    {
        $query = <<<'SQL'
            UPDATE articles
            SET views = views + 1
            WHERE id = :id
        SQL;

        $this->db->execute($query, ['id' => $articleId]);
    }

    /**
     * @return Article[]
     */
    public function getSimilar(int $articleId, int $limit = 3): array
    {
        $query = <<<'SQL'
            SELECT articles.id,
                   articles.slug,
                   articles.name,
                   articles.description,
                   articles.content,
                   articles.views,
                   articles.created_at,
                   articles.cover_path,
                   COUNT(DISTINCT similar_links.category_id) AS shared_categories
            FROM articles
            INNER JOIN articles_categories AS similar_links
                ON similar_links.article_id = articles.id
            INNER JOIN articles_categories AS current_links
                ON current_links.category_id = similar_links.category_id
            WHERE current_links.article_id = :article_id
              AND articles.id <> current_links.article_id
            GROUP BY articles.id
            ORDER BY shared_categories DESC, articles.created_at DESC, articles.id DESC
            LIMIT :limit
        SQL;

        $rows = $this->db->fetchAll($query, [
            'article_id' => $articleId,
            'limit' => $limit,
        ]);

        return array_map(Article::fromRow(...), $rows);
    }

    /**
     * @return Article[]
     */
    public function getByCategory(
        int $categoryId,
        string $sort = 'date',
        int $limit = 6,
        int $offset = 0
    ): array {
        $orderBy = match ($sort) {
            'views' => 'articles.views DESC, articles.id DESC',
            default => 'articles.created_at DESC, articles.id DESC',
        };

        $query = <<<SQL
            SELECT articles.id,
                   articles.slug,
                   articles.name,
                   articles.description,
                   articles.content,
                   articles.views,
                   articles.created_at,
                   articles.cover_path
            FROM articles
            INNER JOIN articles_categories
                ON articles_categories.article_id = articles.id
            WHERE articles_categories.category_id = :category_id
            ORDER BY {$orderBy}
            LIMIT :limit OFFSET :offset
        SQL;

        $rows = $this->db->fetchAll($query, [
            'category_id' => $categoryId,
            'limit' => $limit,
            'offset' => $offset,
        ]);

        return array_map(Article::fromRow(...), $rows);
    }

    public function countByCategory(int $categoryId): int
    {
        $query = <<<'SQL'
            SELECT COUNT(*) AS total
            FROM articles_categories
            WHERE category_id = :category_id
        SQL;

        $row = $this->db->fetchOne($query, ['category_id' => $categoryId]);

        return (int) ($row['total'] ?? 0);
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

    /**
     * @param int[] $categoryIds
     */
    public function attachCategories(int $articleId, array $categoryIds): void
    {
        $query = <<<'SQL'
            INSERT IGNORE INTO articles_categories (article_id, category_id)
            VALUES (:article_id, :category_id)
        SQL;

        foreach ($categoryIds as $categoryId) {
            $this->db->execute($query, [
                'article_id' => $articleId,
                'category_id' => $categoryId,
            ]);
        }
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
