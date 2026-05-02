<?php
include 'koneksi.php';
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM peserta WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Poppins', sans-serif; }

        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #3a7bd5, #8e44ad);
        }

        .card {
            background: white;
            padding: 30px;
            width: 400px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border-radius: 10px;
            border: 1px solid #ddd;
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
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            font-size: 13px;
            color: #555;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Edit Peserta</h2>

    <form method="POST" action="update.php">
        <input type="hidden" name="id" value="<?= $d['id']; ?>">

        <input type="text" name="nama" value="<?= $d['nama']; ?>" required>
        <input type="email" name="email" value="<?= $d['email']; ?>" required>
        <input type="text" name="hp" value="<?= $d['hp']; ?>" required>

        <button type="submit">Update</button>
    </form>

    <a href="data.php" class="back">← Kembali ke Dashboard</a>
</div>

</body>
</html>