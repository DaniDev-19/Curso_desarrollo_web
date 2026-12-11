<?php
require_once __DIR__ . "/../core/Model.php";

class Product extends Model
{
    private const TABLE = "products";

    public function all(): array
    {
        $stmt = $this->db->query(
            "SELECT id, nombre, precio, categoria FROM " .
                self::TABLE .
                " WHERE status = 1 ORDER BY id DESC",
        );
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT id, nombre, precio, categoria FROM " .
                self::TABLE .
                " WHERE id = :id AND status = 1",
        );
        $stmt->execute(["id" => $id]);
        $product = $stmt->fetch();
        return $product === false ? null : $product;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO " .
                self::TABLE .
                " (nombre, precio, categoria) VALUES (:nombre, :precio, :categoria)",
        );
        return $stmt->execute([
            "nombre" => $data["nombre"],
            "precio" => $data["precio"],
            "categoria" => $data["categoria"],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE " .
                self::TABLE .
                " SET nombre = :nombre, precio = :precio, categoria = :categoria WHERE id = :id AND status = 1",
        );
        return $stmt->execute([
            "nombre" => $data["nombre"],
            "precio" => $data["precio"],
            "categoria" => $data["categoria"],
            "id" => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE " .
                self::TABLE .
                " SET status = 0 WHERE id = :id AND status = 1",
        );
        return $stmt->execute(["id" => $id]);
    }
}
