<?php

declare(strict_types=1);

namespace App\Database;

use PDO;

final class Database
{
    private PDO $pdo;

    public function __construct(
        string $hostname,
        string $username,
        string $password,
        string $database,
        int $port = 3306,
    ) {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $hostname,
            $port,
            $database
        );

        $this->pdo = new PDO(
            $dsn,
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }

    public function getPDO(): PDO
    {
        return $this->pdo;
    }
}
