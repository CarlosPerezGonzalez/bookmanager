<?php
/**
 * Modelo Tienda: encapsula todo el acceso a la tabla "tiendas".
 * Todas las consultas usan sentencias preparadas (PDO).
 */
class Tienda
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM tiendas ORDER BY nombre_tienda");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM tiendas WHERE id_tienda = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function count(): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM tiendas");
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    /** Devuelve un arreglo con los mensajes de error (vacío si todo está bien). */
    public function validar(array $d, bool $esNueva = true): array
    {
        $errores = [];
        $id = trim($d['id_tienda'] ?? '');

        if ($esNueva) {
            if ($id === '') {
                $errores[] = 'El ID de la tienda es obligatorio.';
            } elseif (strlen($id) > 4) {
                $errores[] = 'El ID de la tienda debe tener máximo 4 caracteres.';
            }
        }
        if (trim($d['nombre_tienda'] ?? '') === '') {
            $errores[] = 'El nombre de la tienda no puede estar vacío.';
        }
        if (trim($d['ciudad'] ?? '') === '') {
            $errores[] = 'La ciudad no puede estar vacía.';
        }
        return $errores;
    }

    public function create(array $d): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO tiendas (id_tienda, nombre_tienda, direccion_tienda, ciudad, estado, codigo_postal)
             VALUES (:id, :nombre, :direccion, :ciudad, :estado, :cp)"
        );
        return $stmt->execute([
            ':id'        => trim($d['id_tienda']),
            ':nombre'    => trim($d['nombre_tienda']),
            ':direccion' => trim($d['direccion_tienda'] ?? ''),
            ':ciudad'    => trim($d['ciudad']),
            ':estado'    => trim($d['estado'] ?? ''),
            ':cp'        => trim($d['codigo_postal'] ?? ''),
        ]);
    }

    public function update(string $id, array $d): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE tiendas
                SET nombre_tienda = :nombre, direccion_tienda = :direccion,
                    ciudad = :ciudad, estado = :estado, codigo_postal = :cp
              WHERE id_tienda = :id"
        );
        return $stmt->execute([
            ':id'        => $id,
            ':nombre'    => trim($d['nombre_tienda']),
            ':direccion' => trim($d['direccion_tienda'] ?? ''),
            ':ciudad'    => trim($d['ciudad']),
            ':estado'    => trim($d['estado'] ?? ''),
            ':cp'        => trim($d['codigo_postal'] ?? ''),
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM tiendas WHERE id_tienda = :id");
        return $stmt->execute([':id' => $id]);
    }
}
