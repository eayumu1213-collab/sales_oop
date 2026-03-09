<?php

require_once "Database.php";

class Product extends Database
{
    // 1. 全商品を取得する (Dashboard用)
    public function getProducts()
    {
        $sql = "SELECT * FROM products";
        if ($result = $this->conn->query($sql)) {
            return $result;
        } else {
            die("Error retrieving products: " . $this->conn->error);
        }
    }

    // 2. 商品を追加する (Add Product用)
    public function store($request)
    {
        $product_name = $request['product_name'];
        $price        = $request['price'];
        $quantity     = $request['quantity'];

        $sql = "INSERT INTO products (product_name, price, quantity) 
                VALUES ('$product_name', '$price', '$quantity')";

        if ($this->conn->query($sql)) {
            header("location: ../views/dashboard.php");
            exit;
        } else {
            die("Error adding product: " . $this->conn->error);
        }
    }

    // 3. 特定の商品を1つ取得する (Edit / Buy Product用)
    public function getProduct($id)
    {
        $sql = "SELECT * FROM products WHERE id = $id";
        if ($result = $this->conn->query($sql)) {
            return $result->fetch_assoc();
        } else {
            die("Error retrieving product: " . $this->conn->error);
        }
    }

    // 4. 商品情報を更新する (Edit Product用)
    public function update($request, $id)
    {
        $product_name = $request['product_name'];
        $price        = $request['price'];
        $quantity     = $request['quantity'];

        $sql = "UPDATE products 
                SET product_name = '$product_name', price = '$price', quantity = '$quantity' 
                WHERE id = $id";

        if ($this->conn->query($sql)) {
            header("location: ../views/dashboard.php");
            exit;
        } else {
            die("Error updating product: " . $this->conn->error);
        }
    }

    // 5. 商品を削除する (Delete Product用)
    public function delete($id)
    {
        $sql = "DELETE FROM products WHERE id = $id";

        if ($this->conn->query($sql)) {
            header("location: ../views/dashboard.php");
            exit;
        } else {
            die("Error deleting product: " . $this->conn->error);
        }
    }

    // 6. チャレンジ：商品を購入する (Buy Product用)
    public function buy($id, $buy_quantity)
    {
        // SQLで直接在庫を引き算する
        $sql = "UPDATE products SET quantity = quantity - $buy_quantity WHERE id = $id";

        if ($this->conn->query($sql)) {
            header("location: ../views/dashboard.php");
            exit;
        } else {
            die("Error processing purchase: " . $this->conn->error);
        }
    }
}