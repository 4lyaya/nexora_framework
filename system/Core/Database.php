<?php

namespace Nexora\Core;

use PDO;
use PDOException;

class Database
{
    protected static ?PDO $connection = null;

    public static function connect(): PDO
    {
        if (self::$connection) return self::$connection;

        $driver = Config::get('DB_CONNECTION', 'mysql');
        $host = Config::get('DB_HOST', '127.0.0.1');
        $port = Config::get('DB_PORT', '3306');
        $dbname = Config::get('DB_DATABASE', '');
        $user = Config::get('DB_USERNAME', 'root');
        $pass = Config::get('DB_PASSWORD', '');

        if (!$dbname) die("DB_DATABASE is empty! Check your .env file.\n");

        try {
            // 1️⃣ Connect ke MySQL tanpa database
            $dsnWithoutDb = "$driver:host=$host;port=$port;charset=utf8";
            $pdo = new PDO($dsnWithoutDb, $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // 2️⃣ Buat database jika belum ada
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");

            // 3️⃣ Connect ke database yang sudah ada/baru dibuat
            self::$connection = new PDO(
                "$driver:host=$host;port=$port;dbname=$dbname;charset=utf8",
                $user,
                $pass
            );
            self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }

        return self::$connection;
    }
}
