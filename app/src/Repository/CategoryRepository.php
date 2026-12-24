<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final readonly class CategoryRepository
{
    public function __construct(
        private PDO $db,
    ) {
    }

    public function findCategoriesWithPosts(int $count = 3): array
    {
        $stmt = $this->db->prepare(
            "
            SELECT
                cid,
                cname,
                pid,
                pimage,
                ptitle,
                pdesc
            FROM
            (SELECT
                c.id cid,
                c.name cname,
                p.id pid,
                p.image pimage,
                p.title ptitle,
                p.description pdesc,
                ROW_NUMBER() OVER (PARTITION BY c.id ORDER BY p.created_at DESC) AS rn
            FROM
                categories c
                JOIN post_categories pc ON c.id = pc.category_id
                JOIN posts p ON p.id = pc.post_id
            ) as t
            WHERE rn <= :count
            ORDER BY cid ASC, rn ASC"
        );

        $stmt->bindValue(':count', $count, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('
        SELECT
            id,
            name,
            description
        FROM categories
        WHERE id = :id
    ');

        $stmt->execute(['id' => $id]);

        $category = $stmt->fetch(PDO::FETCH_ASSOC);

        return $category ?: null;
    }
}