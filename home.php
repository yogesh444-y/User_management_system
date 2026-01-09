<?php
session_start();
include "db.php";


if($_SERVER["REQUEST_METHOD"] === "POST"){
    $i=$_POST["id"];
    $n = $_POST["name"];
    $t = $_POST["text"];
    $p = $_POST["price"];
    $q=$_POST["quant"];

    $sql = $conn->prepare("INSERT INTO product VALUES(?,?,?,?,?)");
    $sql->bind_param("issii", $i,$n, $t, $p,$q);

    if($sql->execute()){
        echo "<script>alert('Data inserted');</script>";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Modern Product Dashboard</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            min-height: 100vh;
            color: #fff;
        }

        /* NAVBAR */
        .topbar {
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: slideDown 0.8s ease;
        }

        .topbar h4 {
            font-weight: 700;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* HERO */
        .hero {
            text-align: center;
            padding: 60px 20px;
            animation: fadeUp 1s ease;
        }

        .hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
        }

        .hero p {
            opacity: 0.8;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* PRODUCT CARD */
        .product-card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(14px);
            border-radius: 18px;
            padding: 20px;
            transition: 0.4s;
            height: 100%;
            animation: cardPop 0.8s ease forwards;
        }

        @keyframes cardPop {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .product-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
        }

        .price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #00ffd5;
        }

        .btn-modern {
            border-radius: 30px;
            padding: 6px 18px;
            font-size: 0.85rem;
        }

        footer {
            text-align: center;
            padding: 20px;
            opacity: 0.6;
            font-size: 0.85rem;
        }
    </style>
</head>

<body>

<!-- TOP BAR -->
<div class="topbar">
    <h4>🛒 Product Dashboard</h4>
    <div>
        <a href="add.php" class="btn btn-success btn-modern me-2">+ Add</a>
        <a href="logout.php" class="btn btn-outline-light btn-modern">Logout</a>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Manage Your Products</h1>
    <p>Simple • Clean • Modern Dashboard</p>
</div>

<!-- PRODUCTS -->
<div class="container mb-5">
    <div class="row g-4">

    <?php
    $result = $conn->query("SELECT * FROM product");
    while ($row = $result->fetch_assoc()) {
    ?>

        <div class="col-lg-4 col-md-6">
            <div class="product-card">
                <img src="https://images.pexels.com/photos/264636/pexels-photo-264636.jpeg" alt="product">

                <h5 class="mt-3"><?= $row["product_name"] ?></h5>
                <p class="small opacity-75"><?= $row["description"] ?></p>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="price">₹<?= $row["price"] ?></span>
                    <span class="small">Qty: <?= $row["quantity"] ?></span>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <a href="update.php?id=<?= $row['product_id'] ?>" class="btn btn-warning btn-modern w-50">Edit</a>
                    <a href="delete.php?id=<?= $row['product_id'] ?>"
                       onclick="return confirm('Delete this product?')"
                       class="btn btn-danger btn-modern w-50">
                       Delete
                    </a>
                </div>
            </div>
        </div>

    <?php } ?>

    </div>
</div>

<footer>
    © <?= date("Y") ?> Modern Product System
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
