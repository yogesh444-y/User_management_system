<?php 
include "db.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $n=$_POST["name"];
    $p=password_hash($_POST["pass"],PASSWORD_DEFAULT);
    $e=$_POST["email"];
    $phone=$_POST["number"];

    $sql=$conn->prepare("insert into register (username,password,email,phone_number) values(?,?,?,?)");
    $sql->bind_param("sssi",$n,$p,$e,$phone);
    if($sql->execute()){
        echo "<script>alert('Registered successfully'); window.location='login.php';</script>";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Modern Registration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 40px 30px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            animation: fadeUp 1s ease forwards;
        }

        @keyframes fadeUp {
            from {opacity: 0; transform: translateY(40px);}
            to {opacity: 1; transform: translateY(0);}
        }

        h3 {
            color: #fff;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
        }

        .form-floating > .form-control {
            background: rgba(255,255,255,0.2);
            border: none;
            color: #fff;
        }

        .form-floating > label {
            color: rgba(255,255,255,0.7);
        }

        .form-floating > .form-control:focus {
            background: rgba(255,255,255,0.3);
            color: #fff;
            box-shadow: none;
        }

        .btn-modern {
            width: 100%;
            background: #ff4d6d;
            border: none;
            border-radius: 30px;
            padding: 10px 0;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        }

        footer {
            text-align: center;
            margin-top: 20px;
            color: rgba(255,255,255,0.6);
        }

    </style>
</head>
<body>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Modern CSS -->
    <style>
        body {
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #667eea, #764ba2);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 1rem;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
            color: #fff;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.35);
        }

        .glass-card h3 {
            margin-bottom: 1.5rem;
            font-weight: 600;
            color: #fff;
        }

        .form-floating > input {
            border-radius: 0.6rem;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            border: none;
        }

        .form-floating > input:focus {
            background: rgba(255, 255, 255, 0.3);
            color: #fff;
            border: 1px solid #fff;
            box-shadow: none;
        }

        .form-floating > label {
            color: #f0f0f0;
        }

        .btn-modern {
            background: #ff6b81;
            color: #fff;
            width: 100%;
            font-weight: 500;
            border-radius: 50px;
            padding: 0.6rem;
            transition: background 0.3s, transform 0.2s;
            border: none;
        }

        .btn-modern:hover {
            background: #ff4d6d;
            transform: translateY(-2px);
        }

        footer {
            position: absolute;
            bottom: 15px;
            width: 100%;
            text-align: center;
            color: #fff;
            font-size: 0.9rem;
            font-weight: 500;
        }

        @media(max-width: 500px){
            .glass-card {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="glass-card">
        <h3>Register</h3>
        <form method="POST">
            <div class="form-floating mb-3">
                <input type="text" class="form-control" name="name" placeholder="Name" required>
                <label>Name</label>
            </div>

            <div class="form-floating mb-3">
                <input type="password" class="form-control" name="pass" placeholder="Password" required>
                <label>Password</label>
            </div>

            <div class="form-floating mb-3">
                <input type="email" class="form-control" name="email" placeholder="Email" required>
                <label>Email</label>
            </div>

            <div class="form-floating mb-4">
                <input type="number" class="form-control" name="number" placeholder="Phone Number" required>
                <label>Phone Number</label>
            </div>

            <button type="submit" class="btn btn-modern">Register</button>
        </form>
    </div>

    <footer>
        © <?= date("Y") ?> Modern Registration System
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
