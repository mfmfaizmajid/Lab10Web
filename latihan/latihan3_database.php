<?php
require_once __DIR__ . '/../lab10_php_oop/class/Database.php';

try {
    $db = new Database();
    echo "<h3>Status Koneksi: Koneksi database berhasil!</h3>";

    // Uji insert menggunakan prepared statement
    if (isset($_GET['test_insert'])) {
        $ok = $db->insertUser("Mohamad Faiz Majid", "faiz312510338@example.com");
        echo $ok ? "<p>Insert user berhasil.</p>" : "<p>Insert user gagal (email mungkin duplikat).</p>";
    }

    $users = $db->getAllUsers();
    echo "<h4>Daftar Users:</h4><ul>";
    foreach ($users as $u) {
        echo "<li>" . htmlspecialchars($u['nama'], ENT_QUOTES, 'UTF-8') . " (" . htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') . ")</li>";
    }
    echo "</ul>";
} catch (RuntimeException $e) {
    echo "Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
?>
