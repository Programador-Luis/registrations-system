<?php

declare(strict_types=1);

/**
 * Model - Clase base para todos los modelos
 * 
 * Proporciona métodos comunes para interactuar con la base de datos
 */
class Model
{
    protected Database $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Obtener todos los registros
     */
    public function all(): array
    {
        $query = "SELECT * FROM {$this->table}";
        return $this->db->query($query)->fetchAll();
    }

    /**
     * Buscar un registro por ID
     */
    public function find(int $id): ?array
    {
        $query = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1";
        $result = $this->db->query($query, ['id' => $id])->fetch();
        
        return $result ?: null;
    }

    /**
     * Buscar registros con condiciones
     */
    public function where(string $column, $value): array
    {
        $query = "SELECT * FROM {$this->table} WHERE {$column} = :value";
        return $this->db->query($query, ['value' => $value])->fetchAll();
    }

    /**
     * Buscar el primer registro con condiciones
     */
    public function first(string $column, $value): ?array
    {
        $query = "SELECT * FROM {$this->table} WHERE {$column} = :value LIMIT 1";
        $result = $this->db->query($query, ['value' => $value])->fetch();
        
        return $result ?: null;
    }

    /**
     * Crear un nuevo registro
     */
    public function create(array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $query = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        
        $this->db->query($query, $data);
        
        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualizar un registro
     */
    public function update(int $id, array $data): bool
    {
        $set = [];
        foreach (array_keys($data) as $key) {
            $set[] = "{$key} = :{$key}";
        }
        $setString = implode(', ', $set);
        
        $query = "UPDATE {$this->table} SET {$setString} WHERE {$this->primaryKey} = :id";
        
        $data['id'] = $id;
        
        return $this->db->query($query, $data)->rowCount() > 0;
    }

    /**
     * Eliminar un registro
     */
    public function delete(int $id): bool
    {
        $query = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        
        return $this->db->query($query, ['id' => $id])->rowCount() > 0;
    }

    /**
     * Contar registros
     */
    public function count(): int
    {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        $result = $this->db->query($query)->fetch();
        
        return (int) $result['total'];
    }

    /**
     * Ejecutar una consulta personalizada
     */
    public function query(string $sql, array $params = []): object
    {
        return $this->db->query($sql, $params);
    }

    /**
     * Obtener la instancia de la base de datos
     */
    public function getDb(): Database
    {
        return $this->db;
    }
}

