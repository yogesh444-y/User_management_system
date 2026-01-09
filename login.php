<?php 
session_start();
include "db.php";

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $n=$_POST["name"];
    $p=$_POST["pass"];
    $sql=$conn->prepare("select id,password from register where username=?");
    $sql->bind_param("s",$n);
    $sql->execute();
    $sql->store_result();
    $sql->bind_result($id,$password);

    if($sql->fetch() && password_verify($p,$password)){
        $_SESSION['name']=$n;
        header("location:home.php");   
    }else{
        echo "<script>alert('Please type correct username and password');</script>";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Login Page</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Custom CSS for modern look -->
    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-card {
            background: #fff;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }

        .login-card h3 {
            margin-bottom: 1.5rem;
            font-weight: 600;
            color: #333;
        }

        .btn-modern {
            background: #667eea;
            color: #fff;
            width: 100%;
            font-weight: 500;
            border-radius: 50px;
            transition: background 0.3s;
        }

        .btn-modern:hover {
            background: #5a67d8;
        }

        .form-floating > input {
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <form method="POST">
            <h3 class="text-center">Login</h3>

            <div class="form-floating mb-3">
                <input type="text" class="form-control" name="name" id="username" placeholder="Username" required />
                <label for="username">Username</label>
            </div>

            <div class="form-floating mb-3">
                <input type="password" class="form-control" name="pass" id="password" placeholder="Password" required />
                <label for="password">Password</label>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-modern">Login</button>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
</body>
</html>
