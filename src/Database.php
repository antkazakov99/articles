<?php

declare(strict_types=1);

namespace Articles;

use PDO;

class Database
{
    private PDO $pdo;

    public function __construct(string $host, string $username, string $password, string $database, int $port = 3306)
    {
        $dsn = "mysql:host=$host;port=$port;dbname=$database";
        $this->pdo = new PDO($dsn, $username, $password);
    }

    public static function fromEnv(): self
    {
        return new self(
            'db',
            getenv('MYSQL_USER'),
            getenv('MYSQL_PASSWORD'),
            getenv('MYSQL_DATABASE')
        );
    }

    public function execute(string $sql, array $params = []): int
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    public function lastInsertId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }


    public function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function fetchOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() ?: null;
    }
}