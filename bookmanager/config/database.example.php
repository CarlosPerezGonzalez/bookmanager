<?php
// Copia este archivo como database.php y pon tus credenciales reales.
class Database
{
    private string $host   = 'tu_host';
    private string $dbname = 'tu_base_de_datos';
    private string $user   = 'tu_usuario';
    private string $pass   = 'tu_contraseña';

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
