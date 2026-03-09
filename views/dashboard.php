<?php
session_start();

// 【重要】Database.phpはProduct.phpの中で読み込まれるため、ここではProduct.phpだけを呼びます。
// パスが ../classes/Product.php になっていることを確認してください。
require_once "../classes/Product.php";

// ログインガード：ログインしていないユーザーをlogin.phpへリダイレクト
if (!isset($_SESSION['id'])) {
    header("location: login.php");
    exit;
}

$product_obj = new Product();
$all_products = $product_obj->getProducts();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <title>Dashboard</title>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand navbar-white bg-white shadow-sm mb-5">
        <div class="container">
            <a href="dashboard.php" class="navbar-brand">
                <i class="fa-solid fa-house text-dark"></i>
            </a>
            <div class="navbar-nav">
                <span class="navbar-text text-secondary">
                    Welcome, <span class="fw-bold"><?= $_SESSION['username'] ?></span>
                </span>
                <a href="../actions/logout.php" class="nav-link text-danger ms-3">
                    <i class="fa-solid fa-user-xmark"></i>
                </a>
            </div>
        </div>
    </nav>

    <main class="container">
        <div class="row mb-4 align-items-center">
            <div class="col">
                <h2 class="display-6 fw-bold">Product List</h2>
            </div>
            <div class="col text-end">
                <a href="add-product.php" class="text-primary display-6">
                    <i class="fa-solid fa-plus-circle"></i>
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover align-middle m-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th style="width: 150px;"></th> </tr>
                    </thead>
                    <tbody>
                        <?php if ($all_products && $all_products->num_rows > 0): ?>
                            <?php while ($product = $all_products->fetch_assoc()): ?>
                            <tr>
                                <td><?= $product['id'] ?></td>
                                <td><?= $product['product_name'] ?></td>
                                <td>$ <?= number_format($product['price'], 2) ?></td>
                                <td><?= $product['quantity'] ?></td>
                                <td>
                                    <a href="edit-product.php?id=<?= $product['id'] ?>" class="btn btn-outline-warning btn-sm border-0">
                                        <i class="fa-solid fa-pencil-alt"></i>
                                    </a>
                                    <a href="delete-product.php?id=<?= $product['id'] ?>" class="btn btn-outline-danger btn-sm border-0">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted italic">
                                    No products found. <a href="add-product.php">Add your first product!</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>