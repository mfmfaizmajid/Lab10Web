<?php
$db = new Database();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $db->deleteKategori($id);
}
header("Location: /lab10_php_oop/kategori/index");
exit;
?>
