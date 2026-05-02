<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Jejak Kami</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #3a7bd5, #8e44ad);
        }

        .card {
            background: white;
            padding: 40px;
            width: 350px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .logo img {
            width: 60px;
            margin-bottom: 10px;
        }

        h2 {
            color: #333;
        }

        p {
            font-size: 13px;
            color: #888;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 10px;
            border: 1px solid #ddd;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #3a7bd5, #8e44ad);
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            opacity: 0.9;
        }

        .error {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="card">
    <div class="logo">
    <img src="https://cdn-icons-png.flaticon.com/512/854/854878.png" alt="logo">
</div>

    <h2>Jejak Kami</h2>
    <p>Sistem Pendaftaran Peserta</p>

    <form method="POST">
        <input type="text" name="user" placeholder="Username" required>
        <input type="password" name="pass" placeholder="Password" required>

        <button type="submit" name="login">Login</button>
    </form>

    <?php
    if(isset($_POST['login'])){
        if($_POST['user'] == "admin" && $_POST['pass'] == "admin"){
            $_SESSION['login'] = true;
            header("location:data.php");
        } else {
            echo "<div class='error'>Login gagal!</div>";
        }
    }
    ?>
</div>

</body>
</html>