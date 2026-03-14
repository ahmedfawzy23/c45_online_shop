<?php

namespace Classes;

require_once 'DB.php';

use PDO;



class Product extends DB
{
    public function getAll()
    {
        $stmt = $this->conn->prepare("SELECT * FROM products");
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        }
        return [];
    }

    public function getProduct($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_OBJ);
        }
        return [];
    }


    public function create($name, $price, $desc, $img)
    {
        $stmt = $this->conn->prepare("INSERT INTO products (name, price, `desc`, img) VALUES (:name, :price, :desc, :img)");
        return $stmt->execute([
            'name' => $name,
            'price' => $price,
            'desc' => $desc,
            'img' => $img
        ]);
    }

    public function update($id, $name, $price, $desc, $img)
    {
        $stmt = $this->conn->prepare("UPDATE products SET name = :name, price = :price, `desc` = :desc, img = :img WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'name' => $name,
            'price' => $price,
            'desc' => $desc,
            'img' => $img
        ]);
    }


    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
