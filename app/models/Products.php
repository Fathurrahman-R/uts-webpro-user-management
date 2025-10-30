<?php
require_once __DIR__ . '/../core/Database.php';

class Product extends Database
{

    public function all()
    {
        return $this->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        return $this->query("SELECT * FROM products WHERE id = ?", [$id])->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        return $this->query(
            "INSERT INTO products (name, description, price, created) VALUES (?, ?, ?, NOW())",
            [$data['name'], $data['description'], $data['price']]
        );
    }

    public function update($id, $data)
    {
        return $this->query(
            "UPDATE products SET name = ?, description = ?, price = ? WHERE id = ?",
            [$data['name'], $data['description'], $data['price'], $id]
        );
    }

    public function delete($id)
    {
        return $this->query("DELETE FROM products WHERE id = ?", [$id]);
    }
}
