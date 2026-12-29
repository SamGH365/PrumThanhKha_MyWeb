<?php

class DatabasePDO
{
    private static string $host = "localhost";
    private static int $port = 3306;
    private static string $database = "myshop";
    private static string $username = "root";
    private static string $password = "";
    private static ?PDO $conn = null;

    public static function getConnection(): PDO
    {
        if (self::$conn === null) {
            $dsn = "mysql:host=" . self::$host
                . ";port=" . self::$port
                . ";dbname=" . self::$database
                . ";charset=utf8mb4";

            self::$conn = new PDO($dsn, self::$username, self::$password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }

        return self::$conn;
    }
}
