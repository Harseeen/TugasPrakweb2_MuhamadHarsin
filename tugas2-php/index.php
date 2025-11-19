<?php
$buah = [
    ["nama" => "Apel", "desc" => "Renyah, manis, dan banyak mengandung serat."],
    ["nama" => "Jeruk", "desc" => "Asam-manis dan sangat kaya vitamin C."],
    ["nama" => "Mangga", "desc" => "Manis legit dengan aroma tropis yang kuat."],
    ["nama" => "Pisang", "desc" => "Tekstur lembut dan sumber energi alami."],
    ["nama" => "Semangka", "desc" => "Segar, berair, dan cocok untuk cuaca panas."],
    ["nama" => "Anggur", "desc" => "Manis dan punya rasa unik yang khas."]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buah-Buahan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding: 30px; }
        .card {
            cursor: pointer;
            transition: 0.2s;
            border-radius: 12px;
            text-align: left !important; }
        .card:hover {
            transform: scale(1.02);}
        .card-jeruk {
            background-color: #ffdfa8 !important;
            border: 2px solid orange !important; }
        h2 {
            text-align: left !important;
            margin-bottom: 20px; }
    </style>
</head>

<body>

<div class="container">
    <h2 class="fw-bold">Daftar Buah-Buahan</h2>
    <div class="row g-3">
        <?php foreach ($buah as $b) : ?>
            <?php 
                $nama = $b["nama"];
                $desc = $b["desc"];
                $className = ($nama === "Jeruk") ? "card card-jeruk" : "card"; 
            ?>
            <div class="col-md-3">
                <div class="<?= $className ?>" onclick="alert('Anda Memilih : <?= $nama ?>')">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold"><?= $nama ?></h5>
                        <p class="card-text" style="font-size: 14px; margin-top: 5px;"><?= $desc ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
