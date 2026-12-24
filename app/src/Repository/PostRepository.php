<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final readonly class PostRepository
{
    public const SORT_VIEWS = 'views';
    public const SORT_DATE = 'date';
    public const SORT_ASC = 'ASC';
    public const SORT_DESC = 'DESC';

    public function __construct(
        private PDO $db,
    ) {
    }

    public function findPostAndCategoriesById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            '
            SELECT
                p.id,
                p.image,
                p.title,
                p.description,
                p.content,
                p.views,
                p.created_at,
                c.name as cname,
                c.id as cid,
                c.description as cdesc
            FROM posts p
            LEFT JOIN post_categories pc ON pc.post_id = p.id
            LEFT JOIN categories c ON c.id = pc.category_id
            WHERE p.id = :id'
        );

        $stmt->execute(['id' => $id]);

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    public function findRelatedPosts(int $id, int $limit = 3): ?array
    {
        $stmt = $this->db->prepare(
            '
            SELECT DISTINCT
                p.id,
                p.title,
                p.image,
                p.description,
                p.created_at
            FROM posts p
            JOIN post_categories pc ON pc.post_id = p.id
            WHERE p.id != :pid AND pc.category_id IN (
                SELECT category_id
                FROM post_categories
                WHERE post_id = :pcid
            ) LIMIT :limit;'
        );

        $stmt->bindValue(':pid', $id, PDO::PARAM_INT);
        $stmt->bindValue(':pcid', $id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);

        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    public function findPostsByCategory(
        int $categoryId,
        int $page = 1,
        int $perPage = 10,
        string $sort = self::SORT_DATE,
        string $sortDirection = self::SORT_DESC
    ): array {
        $orderBy = match ($sort) {
            self::SORT_VIEWS => 'p.views',
            self::SORT_DATE => 'p.created_at',
            default => 'p.created_at',
        };

        $sortDirection = strtoupper($sortDirection) === self::SORT_ASC
            ? self::SORT_ASC
            : self::SORT_DESC;

        $page = max(1, $page);
        $perPage = max(1, $perPage);
        $offset = ($page - 1) * $perPage;

        $stmt = $this->db->prepare("
            SELECT
                p.id,
                p.title,
                p.image,
                p.description,
                p.views,
                p.created_at
            FROM posts p
            JOIN post_categories pc ON pc.post_id = p.id
            WHERE pc.category_id = :category_id
            ORDER BY $orderBy $sortDirection, p.id DESC
            LIMIT :limit OFFSET :offset
        ");

        $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countPostsByCategory(int $categoryId): int
    {
        $stmt = $this->db->prepare('
        SELECT COUNT(*)
        FROM post_categories
        WHERE category_id = :category_id
    ');

        $stmt->execute([
            'category_id' => $categoryId,
        ]);

        return (int) $stmt->fetchColumn();
    }
}