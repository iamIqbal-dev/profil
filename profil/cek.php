<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Profil</title>
    <link href="https://s.id/bOSTRAP" rel="stylesheet">
    <link rel="stylesheet" href="https://s.id/iconbts">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php
$nama = "Kholis Iqbal";
$profesi = "Calon TIM IT";
$email = "kholis45a@gmail.com";
$alamat = "Ngrancang, Mantingan, Ngawi, Indonesia";

$skills = [
    ["HTML & CSS", "90", "success"],
    ["PHP", "85", "info"],
    ["Bootstrap", "80", "warning"],
    ["JavaScript", "75", "danger"]
];
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">MyProfile</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <?php foreach (["About"=>"about","Skills"=>"skills","Contact"=>"contact"] as $menu => $link): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="#<?= $link ?>"><?= $menu ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero text-center">
    <div class="container">
        <img src="img/foto-saya.jpg" class="profile-img mb-3" alt="Foto Profil">
        <h1><?= $nama ?></h1>
        <p class="lead"><?= $profesi ?></p>
    </div>
</section>

<!-- About -->
<section id="about" class="container my-5">
    <div class="card shadow">
        <div class="card-body">
            <h3>About Me</h3>
            <p>
                Halo! Saya <strong><?= $nama ?></strong>, seorang 
                <strong><?= $profesi ?></strong> yang tertarik pada 
                pengembangan website dan teknologi modern.
            </p>
        </div>
    </div>
</section>

<!-- Skills -->
<section id="skills" class="container my-5">
    <h3 class="text-center mb-4">My Skills</h3>

    <?php foreach ($skills as [$skill, $nilai, $warna]): ?>
        <label><?= $skill ?></label>
        <div class="progress mb-3">
            <div class="progress-bar bg-<?= $warna ?>" style="width:<?= $nilai ?>%">
                <?= $nilai ?>%
            </div>
        </div>
    <?php endforeach; ?>
</section>

<!-- Contact -->
<section id="contact" class="container my-5">
    <div class="card shadow">
        <div class="card-body text-center">
            <h3>Contact Me</h3>
            <p><strong>Email:</strong> <?= $email ?></p>
            <p><strong>Alamat:</strong> <?= $alamat ?></p>

            <div class="social-icon">
                <a href="#"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-github"></i></a>
                <a href="#"><i class="bi bi-linkedin"></i></a>
            </div>
        </div>
    </div>
</section>

<footer class="bg-dark text-white text-center p-3">
    © 2026 <?= $nama ?> | All Rights Reserved
</footer>

</body>
</html>