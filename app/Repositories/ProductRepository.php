<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductRepository
{
    protected $pdo;

    public function __construct()
    {
        $this->pdo = DB::connection()->getPdo();
    }

    public function paginate(int $perPage = 10, int $page = 1): array
    {
        $offset = ($page - 1) * $perPage;

        $stmt = $this->pdo->prepare('SELECT * FROM products ORDER BY id DESC LIMIT :limit OFFSET :offset');
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $countStmt = $this->pdo->query('SELECT COUNT(*) as cnt FROM products');
        $total = (int) $countStmt->fetch(\PDO::FETCH_ASSOC)['cnt'];

        $products = array_map(fn($row) => Product::fromArray($row), $items);

        return ['data' => $products, 'total' => $total, 'per_page' => $perPage, 'current_page' => $page];
    }

    public function find(int $id): ?Product
    {
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ? Product::fromArray($row) : null;
    }

    public function create(array $data): Product
    {
        // Use RETURNING id for Postgres compatibility; works on other drivers too when supported
        $now = date('Y-m-d H:i:s');
        $sql = 'INSERT INTO products (name, description, created_at, updated_at) VALUES (:name, :description, :created_at, :updated_at) RETURNING id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':name' => $data['name'],
            ':description' => $data['description'] ?? null,
            ':created_at' => $now,
            ':updated_at' => $now,
        ]);

        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        $id = $row['id'] ?? null;
        return $id ? $this->find((int) $id) : throw new \RuntimeException('Failed to create product');
    }

    public function update(int $id, array $data): ?Product
    {
        $stmt = $this->pdo->prepare('UPDATE products SET name = :name, description = :description, updated_at = :updated_at WHERE id = :id');
        $stmt->execute([
            ':name' => $data['name'],
            ':description' => $data['description'] ?? null,
            ':updated_at' => date('Y-m-d H:i:s'),
            ':id' => $id,
        ]);

        return $this->find($id);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
