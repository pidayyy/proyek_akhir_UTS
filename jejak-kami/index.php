<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Jejak Kami</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #f5f7fa;
}

/* NAVBAR */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 40px;
    position: fixed;
    width: 100%;
    top: 0;
    z-index: 999;

    background: white;
    border-bottom: 3px solid #8CC63F;
}

.logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
    color: #154A6A;
}

.logo img {
    width: 35px;
}

.menu a {
    text-decoration: none;
    margin-left: 20px;
    color: #333;
    font-weight: 500;
    transition: 0.3s;
}

.menu a:hover {
    color: #8CC63F;
}

/* HERO */
.hero {
    height: 100vh;
    background: linear-gradient(
        rgba(21,74,106,0.8),
        rgba(21,74,106,0.8)
    ),
    url('/jejak-kami/resources/jejak3.jpg') center/cover;

    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    color: white;
    padding-top: 80px;
}

.hero h1 {
    font-size: 50px;
}

.hero p {
    font-size: 18px;
}

/* BUTTON */
.btn {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 20px;
    border-radius: 10px;
    text-decoration: none;
    color: white;
    background: linear-gradient(135deg, #8CC63F, #2c7be5);
    transition: 0.3s;
}

.btn:hover {
    transform: scale(1.05);
}

/* SECTION */
.section {
    padding: 80px 40px;
    text-align: center;
}

.section h2 {
    color: #154A6A;
}

/* EVENT */
.events {
    display: flex;
    gap: 25px;
    justify-content: center;
    flex-wrap: wrap;
}

.card {
    width: 250px;
    border-radius: 15px;
    overflow: hidden;
    background: white;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}

.card img {
    width: 100%;
    height: 160px;
    object-fit: cover;
}

.card-body {
    padding: 15px;
}

.card-body h4 {
    margin: 10px 0 5px;
    color: #154A6A;
}

.card-body p {
    font-size: 13px;
    color: #777;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .events {
        flex-direction: column;
        align-items: center;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">
        <img src="resources/logo-jejak.png">
        <span>Jejak Kami</span>
    </div>

    <div class="menu">
        <a href="#">Home</a>
        <a href="#event">Kegiatan</a>
        <a href="login.php">Login</a>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <div>
        <h1>Jejak Kami</h1>
        <p>Menjadi Jejak Kebaikan untuk Sesama</p>
        <a href="daftar.php" class="btn">Gabung Kebaikan</a>
    </div>
</div>

<!-- ABOUT -->
<div class="section">
    <h2>Tentang Kami</h2>
    <p>
        Jejak Kami adalah lembaga sosial yang bergerak dalam kegiatan berbagi dan kemanusiaan.
        Kami hadir untuk menebar manfaat melalui berbagai kegiatan seperti santunan, bakti sosial,
        dan aksi kebaikan lainnya.
    </p>
</div>

<!-- EVENTS -->
<div class="section" id="event">
    <h2>Kegiatan Kami</h2>

    <div class="events">

        <div class="card">
            <img src="https://images.unsplash.com/photo-1509099836639-18ba1795216d">
            <div class="card-body">
                <h4>Santunan Anak Yatim</h4>
                <p>Berbagi kebahagiaan bersama anak-anak yatim</p>
            </div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac">
            <div class="card-body">
                <h4>Bakti Sosial</h4>
                <p>Membantu masyarakat yang membutuhkan</p>
            </div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1544025162-d76694265947">
            <div class="card-body">
                <h4>Berbagi Sembako</h4>
                <p>Penyaluran bantuan kepada yang membutuhkan</p>
            </div>
        </div>

    </div>

    <br><br>
    <a href="daftar.php" class="btn">Ikut Berpartisipasi</a>
</div>

</body>
</html>