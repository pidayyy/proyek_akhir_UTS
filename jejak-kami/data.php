<?php
session_start();
if(!isset($_SESSION['login'])){
    header("location:login.php");
    exit;
}

include 'koneksi.php';

// hitung total peserta
$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peserta"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Jejak Kami</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: linear-gradient(135deg, #3a7bd5, #8e44ad);
        }

        .container {
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-top: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .stats {
            font-size: 18px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th, table td {
            padding: 12px;
            text-align: left;
        }

        table th {
            background: #f1f1f1;
        }

        table tr:nth-child(even) {
            background: #fafafa;
        }

        .btn {
            padding: 6px 12px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            font-size: 12px;
        }

        .edit {
            background: #3498db;
        }

        .hapus {
            background: #e74c3c;
        }

        .logout {
            background: white;
            color: #333;
            padding: 8px 15px;
            border-radius: 10px;
            text-decoration: none;
        }

    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Dashboard Jejak Kami</h2>
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <div class="card">
        <div class="stats">
            Total Peserta: <?= $total; ?>
        </div>
    </div>

    <div class="card">
        <h3>Data Peserta</h3>

        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            $data = mysqli_query($conn, "SELECT * FROM peserta");

            while($d = mysqli_fetch_array($data)){
            ?>
            <a href="daftar.php" class="btn edit">+ Tambah Peserta</a>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $d['nama']; ?></td>
                <td><?= $d['email']; ?></td>
                <td><?= $d['hp']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $d['id']; ?>" class="btn edit">Edit</a>
                    <a href="hapus.php?id=<?= $d['id']; ?>" class="btn hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>

        </table>
    </div>

</div>

</body>
</html>