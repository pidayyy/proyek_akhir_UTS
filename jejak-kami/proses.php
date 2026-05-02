<?php
include 'koneksi.php';

$nama   = $_POST['nama'];
$email  = $_POST['email'];
$hp     = $_POST['hp'];
$jk     = $_POST['jk'];
$alamat = $_POST['alamat'];

$query = "INSERT INTO peserta (nama, email, hp, jk, alamat)
          VALUES ('$nama','$email','$hp','$jk','$alamat')";

$success = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Status Pendaftaran</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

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
            border-radius: 20px;
            text-align: center;
            width: 350px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .icon {
            font-size: 50px;
            margin-bottom: 10px;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            border-radius: 10px;
            text-decoration: none;
            color: white;
            background: linear-gradient(135deg, #3a7bd5, #8e44ad);
        }

    </style>
</head>

<body>

<div class="card">

<?php if($success){ ?>
    <div class="icon success">✔️</div>
    <h2>Pendaftaran Berhasil!</h2>
    <p>Data kamu sudah tersimpan.</p>

    <a href="daftar.php">Daftar Lagi</a>
    <br>
    <a href="data.php">Ke Dashboard</a>

<?php } else { ?>
    <div class="icon error">❌</div>
    <h2>Gagal Menyimpan</h2>
    <p><?= mysqli_error($conn); ?></p>

    <a href="daftar.php">Kembali</a>
<?php } ?>

</div>

</body>
</html>