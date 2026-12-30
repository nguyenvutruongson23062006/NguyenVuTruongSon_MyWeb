<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/DatabasePDO.php';

abstract class BaseDAO
{
    protected PDO $connection;

    public function __construct()
    {
        $this->connection = DatabasePDO::getConnection();
    }

    protected function run(string $sql, array $parameters = []): PDOStatement
    {
        $statement = $this->connection->prepare($sql);
        $statement->execute($parameters);
        return $statement;
    }

    protected function findRow(string $sql, array $parameters): ?array
    {
        $row = $this->run($sql, $parameters)->fetch();
        return $row === false ? null : $row;
    }
}
