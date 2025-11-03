<?php
// File: koneksi_database/database.php

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        // Ambil konfigurasi dari folder config
        $config = require __DIR__ . '/../config/config.php';

        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";

        try {
            $this->pdo = new PDO($dsn, $config['username'], $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            die('❌ Koneksi database gagal: ' . $e->getMessage());
        }
    }

    // Pola Singleton
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }

    // Cegah cloning
    private function __clone() {}
}