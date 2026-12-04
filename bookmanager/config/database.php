<?php
// Credenciales LOCALES (Laragon). En InfinityFree cambia estos 4 valores
// por los de tu panel (MySQL Databases).
class Database
{
    private string $host   = 'localhost';
    private string $dbname = 'dblibreria';
    private string $user   = 'root';
    private string $pass   = '';

    public function getConnection(): PDO
    {
        try {
            return new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->user,
                $this->pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            die('Error de conexión a la base de datos: ' . $e->getMessage());
        }
    }
}
