<?php
include 'koneksi.php';

$id    = $_POST['id'];
$nama  = $_POST['nama'];
$email = $_POST['email'];
$hp    = $_POST['hp'];

$query = mysqli_query($conn, "UPDATE peserta SET 
    nama='$nama',
    email='$email',
    hp='$hp'
    WHERE id='$id'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Status Update</title>

<style>
body {
    font-family: Poppins;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background: linear-gradient(135deg, #3a7bd5, #8e44ad);
}
.card {
    background: white;
    padding: 30px;
    border-radius: 20px;
    text-align: center;
}
a {
    display: inline-block;
    margin-top: 10px;
    padding: 10px;
    background: #3a7bd5;
    color: white;
    border-radius: 10px;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="card">
<?php if($query){ ?>
    <h2>✅ Data berhasil diupdate</h2>
    <a href="data.php">Kembali ke Dashboard</a>
<?php } else { ?>
    <h2>❌ Gagal update</h2>
    <a href="data.php">Kembali</a>
<?php } ?>
</div>

</body>
</html>