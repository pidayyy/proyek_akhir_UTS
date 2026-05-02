<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - Jejak Kami</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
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
            width: 400px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .title {
            text-align: center;
            margin-bottom: 20px;
        }

        .title h2 {
            margin: 0;
        }

        .title p {
            font-size: 13px;
            color: #888;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border-radius: 10px;
            border: 1px solid #ddd;
            outline: none;
        }

        textarea {
            resize: none;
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
            margin-top: 10px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            font-size: 13px;
            color: #555;
            text-decoration: none;
        }

        .back:hover {
            text-decoration: underline;
        }

    </style>
</head>

<body>

<div class="card">

    <div class="title">
        <h2>Form Pendaftaran</h2>
        <p>Jejak Kami</p>
    </div>

    <form method="POST" action="proses.php" id="formDaftar">
        <input type="text" name="nama" placeholder="Nama Lengkap">
        <input type="email" name="email" placeholder="Email">
        <input type="text" name="hp" placeholder="No HP">

        <select name="jk">
            <option value="">Pilih Jenis Kelamin</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        <textarea name="alamat" placeholder="Alamat"></textarea>

        <button type="submit">Daftar Sekarang</button>
    </form>

    <a href="index.php" class="back">← Kembali ke Beranda</a>

</div>
    <script>
document.getElementById("formDaftar").addEventListener("submit", function(e){

    let nama = document.querySelector("[name='nama']").value.trim();
    let email = document.querySelector("[name='email']").value.trim();
    let hp = document.querySelector("[name='hp']").value.trim();

    if(nama === "" || email === "" || hp === ""){
        e.preventDefault();

        showAlert("⚠️ Semua field wajib diisi!");
    }
});

function showAlert(message){
    let alertBox = document.createElement("div");

    alertBox.innerHTML = message;

    alertBox.style.position = "fixed";
    alertBox.style.top = "20px";
    alertBox.style.right = "20px";
    alertBox.style.padding = "15px 20px";
    alertBox.style.background = "linear-gradient(135deg, #e74c3c, #c0392b)";
    alertBox.style.color = "white";
    alertBox.style.borderRadius = "10px";
    alertBox.style.boxShadow = "0 10px 20px rgba(0,0,0,0.2)";
    alertBox.style.zIndex = "999";

    document.body.appendChild(alertBox);

    setTimeout(() => {
        alertBox.remove();
    }, 3000);
}
</script>

</body>
</html>