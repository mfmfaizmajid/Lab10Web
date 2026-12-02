<?php
$db = new Database();
$kategoriList = $db->getAllKategori();
$kategoriOptions = [];
foreach ($kategoriList as $kat) {
    $kategoriOptions[$kat['id']] = $kat['nama_kategori'];
}

$error = "";
$judulVal = $_POST['judul'] ?? "";
$kategoriVal = $_POST['kategori_id'] ?? "";
$statusVal = $_POST['status'] ?? "Published";
$tagVal = $_POST['tag'] ?? [];
$isiVal = $_POST['isi'] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($judulVal);
    $kategori_id = !empty($kategoriVal) ? (int)$kategoriVal : null;
    $status = in_array($statusVal, ['Draft', 'Published'], true) ? $statusVal : 'Published';
    $tagString = is_array($tagVal) ? implode(",", $tagVal) : "";
    $isi = trim($isiVal);

    if ($judul === "" || $isi === "") {
        $error = "Judul dan Isi artikel wajib diisi!";
    } else {
        if ($db->insertArtikel($judul, $kategori_id, $status, $tagString, $isi)) {
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        } else {
            $error = "Gagal menyimpan artikel ke database.";
        }
    }
}

$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text", [], true, $judulVal);
$form->addField("kategori_id", "Kategori", "select", $kategoriOptions, true, $kategoriVal);
$form->addField("status", "Status Publikasi", "radio", ["Published" => "Published", "Draft" => "Draft"], true, $statusVal);
$form->addField("tag", "Tag Topik", "checkbox", ["php" => "PHP", "oop" => "OOP", "mysql" => "MySQL", "web" => "Web"], false, $tagVal);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $isiVal);
?>
<h2>Tambah Artikel</h2>
<?php if ($error !== ""): ?>
    <div class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
