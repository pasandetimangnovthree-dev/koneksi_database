<?php
// File: index.php
require_once __DIR__ . '/koneksi_database/database.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "<h2 style='color: green;'>✅ Koneksi ke database berhasil!</h2>";
} catch (Exception $e) {
    echo "<h2 style='color: red;'>❌ Koneksi gagal: " . $e->getMessage() . "</h2>";
}