<?php

declare(strict_types=1);

/**
 * Database - Clase para manejar la conexión y consultas a la base de datos
 * 
 * Utiliza PDO para interactuar con la base de datos
 */
class Database
{
    private ?PDO $connection = null;
    private ?PDOStatement $statement = null;

    /**
     * Constructor - Establece la conexión a la base de datos
     */
    public function __construct()
    {
        $this->connect();
    }

    /**
     * Conectar a la base de datos
     */
    private function connect(): void
    {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }

    /**
     * Ejecutar una consulta preparada
     */
    public function query(string $sql, array $params = []): self
    {
        try {
            $this->statement = $this->connection->prepare($sql);
            $this->statement->execute($params);
            
            return $this;
        } catch (PDOException $e) {
            die("Error en la consulta: " . $e->getMessage() . " | SQL: " . $sql);
        }
    }

    /**
     * Obtener todos los resultados
     */
    public function fetchAll(): array
    {
        return $this->statement->fetchAll();
    }

    /**
     * Obtener un solo resultado
     */
    public function fetch()
    {
        return $this->statement->fetch();
    }

    /**
     * Obtener el número de filas afectadas
     */
    public function rowCount(): int
    {
        return $this->statement->rowCount();
    }

    /**
     * Obtener el último ID insertado
     */
    public function lastInsertId(): string
    {
        return $this->connection->lastInsertId();
    }

    /**
     * Iniciar una transacción
     */
    public function beginTransaction(): bool
    {
        return $this->connection->beginTransaction();
    }

    /**
     * Confirmar una transacción
     */
    public function commit(): bool
    {
        return $this->connection->commit();
    }

    /**
     * Revertir una transacción
     */
    public function rollBack(): bool
    {
        return $this->connection->rollBack();
    }

    /**
     * Obtener la conexión PDO
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}

