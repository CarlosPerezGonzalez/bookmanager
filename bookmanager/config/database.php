<?php
// Lee las variables de entorno (Railway); si no existen, usa los valores de Laragon.
class Database
{
    public function getConnection(): PDO
    {
        $host   = getenv('MYSQLHOST') ?: 'localhost';
        $port   = getenv('MYSQLPORT') ?: '3306';
        $dbname = getenv('MYSQLDATABASE') ?: 'dblibreria';
        $user   = getenv('MYSQLUSER') ?: 'root';
        $pass   = getenv('MYSQLPASSWORD') ?: '1234';

        try {
            return new PDO(
                "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            die('Error de conexión: ' . $e->getMessage() . ' | host usado: ' . $host);
        }
    }
}
