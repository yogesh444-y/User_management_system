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
        header("location:home.php");
        echo "<script>alert('Data inserted');</script>";
    }
}
?><!doctype html>
<html lang="en">
<head>
    <title>Add Product</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1f4037, #99f2c8);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Glass Card */
        .glass-form {
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(16px);
            border-radius: 18px;
            padding: 30px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
            animation: slideUp 0.9s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        h3 {
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
            color: #fff;
        }

        /* Inputs */
        .form-control {
            border-radius: 12px;
            border: none;
            padding: 14px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 2px rgba(255,255,255,0.7);
        }

        label {
            color: #555;
        }

        /* Button */
        .btn-modern {
            border-radius: 30px;
            padding: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        footer {
            position: fixed;
            bottom: 10px;
            width: 100%;
            text-align: center;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.7);
        }
    </style>
</head>

<body>

<div class="glass-form">
    <h3>➕ Add Product</h3>

    <form action="" method="POST">

        <div class="form-floating mb-3">
            <input type="number" class="form-control" name="id" id="pid" placeholder="ID">
            <label for="pid">Product ID</label>
        </div>

        <div class="form-floating mb-3">
            <input type="text" class="form-control" name="name" id="pname" placeholder="Name">
            <label for="pname">Product Name</label>
        </div>

        <div class="form-floating mb-3">
            <input type="text" class="form-control" name="text" id="desc" placeholder="Description">
            <label for="desc">Product Description</label>
        </div>

        <div class="form-floating mb-3">
            <input type="number" class="form-control" name="price" id="price" placeholder="Price">
            <label for="price">Product Price</label>
        </div>

        <div class="form-floating mb-4">
            <input type="number" class="form-control" name="quant" id="qty" placeholder="Quantity">
            <label for="qty">Product Quantity</label>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-danger btn-modern">
                ADD PRODUCT
            </button>
        </div>

    </form>
</div>

<footer>
    © <?= date("Y") ?> Product Management System
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
