<?php
$db = new Database();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$kategori = $db->getKategoriById($id);

if (!$kategori) {
    echo "<h2>Kategori tidak ditemukan</h2>";
    return;
}

$error = "";
$namaVal = $_POST['nama_kategori'] ?? $kategori['nama_kategori'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($namaVal);
    if ($nama === "") {
        $error = "Nama kategori wajib diisi!";
    } else {
        if ($db->updateKategori($id, $nama)) {
            header("Location: /lab10_php_oop/kategori/index");
            exit;
        } else {
            $error = "Gagal mengubah kategori.";
        }
    }
}

$form = new Form("", "Perbarui Kategori");
$form->addField("nama_kategori", "Nama Kategori", "text", [], true, $namaVal);
?>
<h2>Ubah Kategori</h2>
<?php if ($error !== ""): ?>
    <div class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
