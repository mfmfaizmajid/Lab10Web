<?php
require_once __DIR__ . '/../lab10_php_oop/class/Form.php';

$form = new Form("", "Kirim Data Mahasiswa");
$form->addField("nim", "NIM", "text", [], true, "312510338");
$form->addField("nama", "Nama Lengkap", "text", [], true, "Mohamad Faiz Majid");
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], true);
$form->addField("pass", "Password", "password", [], true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], true, "L");
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
], true, "Islam");
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], true, "Bekasi, Jawa Barat");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 2 - Form Dinamis</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 500px; }
        td { padding: 8px; vertical-align: top; }
        .result { margin-top: 20px; padding: 15px; background: #f4f6f8; border: 1px solid #ccc; width: 470px; }
    </style>
</head>
<body>
    <h2>Latihan 2: Pengembangan Form Dinamis</h2>
    <?php $form->displayForm(); ?>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <div class="result">
            <h3>Hasil Input Form (Escaped HTML):</h3>
            <p><strong>NIM:</strong> <?= htmlspecialchars($_POST['nim'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Nama:</strong> <?= htmlspecialchars($_POST['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Tanggal Lahir:</strong> <?= htmlspecialchars($_POST['tgl_lahir'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Jenis Kelamin:</strong> <?= htmlspecialchars($_POST['jenis_kelamin'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Agama:</strong> <?= htmlspecialchars($_POST['agama'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Hobi:</strong> 
                <?php 
                $hobi = $_POST['hobi'] ?? [];
                echo is_array($hobi) ? htmlspecialchars(implode(", ", $hobi), ENT_QUOTES, 'UTF-8') : '-';
                ?>
            </p>
            <p><strong>Alamat:</strong> <?= nl2br(htmlspecialchars($_POST['alamat'] ?? '', ENT_QUOTES, 'UTF-8')) ?></p>
        </div>
    <?php endif; ?>
</body>
</html>
