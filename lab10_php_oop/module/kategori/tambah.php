<?php
$db = new Database();
$error = "";
$namaVal = $_POST['nama_kategori'] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($namaVal);
    if ($nama === "") {
        $error = "Nama kategori wajib diisi!";
    } else {
        if ($db->insertKategori($nama)) {
            header("Location: /lab10_php_oop/kategori/index");
            exit;
        } else {
            $error = "Gagal menambah kategori.";
        }
    }
}

$form = new Form("", "Simpan Kategori");
$form->addField("nama_kategori", "Nama Kategori", "text", [], true, $namaVal);
?>
<h2>Tambah Kategori</h2>
<?php if ($error !== ""): ?>
    <div class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
