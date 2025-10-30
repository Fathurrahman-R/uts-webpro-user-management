<?php
require_once __DIR__ . '/../models/Products.php';

class ProductController
{
    private $product;

    public function __construct()
    {
        $this->product = new Product();
    }

    public function index()
    {
        $products = $this->product->all();
        include __DIR__ . '/../views/products/index.php';
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'price' => $_POST['price']
            ];
            $this->product->create($data);
            $_SESSION['controller'] = 'product';
            $_SESSION['action'] = 'index';
            header("Location: index.php");
            exit;
        }
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) die('ID tidak ditemukan.');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'price' => $_POST['price']
            ];
            $this->product->update($id, $data);
            $_SESSION['controller'] = 'product';
            $_SESSION['action'] = 'index';
            header("Location: index.php");
            exit;
        }

        $product = $this->product->find($id);
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->product->delete($id);
        }
        $_SESSION['controller'] = 'product';
        $_SESSION['action'] = 'index';
        header("Location: index.php");
        exit;
    }
}
