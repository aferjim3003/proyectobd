<?php
declare(strict_types=1);

class Conexion
{
    private PDO $conexion;

    public function __construct()
    {
        $host = getenv('DB_HOST') ?: 'db';
        $database = getenv('DB_NAME') ?: 'musica';
        $username = getenv('DB_USER') ?: 'app';
        $password = getenv('DB_PASSWORD') ?: '';
        $dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";

        $this->conexion = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public function obtener(): PDO
    {
        return $this->conexion;
    }
}