<?php
/**
 * Modelo Titulo: encapsula todo el acceso a la tabla "titulos".
 * Incluye getPublicadores() para llenar el <select> de editoriales.
 */
class Titulo
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            "SELECT t.*, p.nombre_pub
               FROM titulos t
          LEFT JOIN publicadores p ON t.id_pub = p.id_pub
           ORDER BY t.titulo"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM titulos WHERE id_titulo = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Editoriales para el <select> del formulario. */
    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare("SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function count(): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM titulos");
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    /** Devuelve un arreglo con los mensajes de error (vacío si todo está bien). */
    public function validar(array $d, bool $esNuevo = true): array
    {
        $errores = [];
        $id = trim($d['id_titulo'] ?? '');

        if ($esNuevo) {
            if ($id === '') {
                $errores[] = 'El ID del título es obligatorio.';
            } elseif (strlen($id) > 6) {
                $errores[] = 'El ID del título debe tener máximo 6 caracteres.';
            }
        }
        if (trim($d['titulo'] ?? '') === '') {
            $errores[] = 'El título no puede estar vacío.';
        }
        if (trim($d['id_pub'] ?? '') === '') {
            $errores[] = 'Debes seleccionar una editorial.';
        }
        $precio = $d['precio'] ?? '';
        if ($precio === '' || !is_numeric($precio)) {
            $errores[] = 'El precio debe ser un número.';
        } elseif ((float)$precio < 0) {
            $errores[] = 'El precio no puede ser negativo.';
        }
        return $errores;
    }

    public function create(array $d): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, notas)
             VALUES (:id, :titulo, :tipo, :pub, :precio, :notas)"
        );
        return $stmt->execute([
            ':id'     => trim($d['id_titulo']),
            ':titulo' => trim($d['titulo']),
            ':tipo'   => trim($d['tipo'] ?? ''),
            ':pub'    => $d['id_pub'],
            ':precio' => $d['precio'],
            ':notas'  => trim($d['notas'] ?? ''),
        ]);
    }

    public function update(string $id, array $d): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE titulos
                SET titulo = :titulo, tipo = :tipo, id_pub = :pub,
                    precio = :precio, notas = :notas
              WHERE id_titulo = :id"
        );
        return $stmt->execute([
            ':id'     => $id,
            ':titulo' => trim($d['titulo']),
            ':tipo'   => trim($d['tipo'] ?? ''),
            ':pub'    => $d['id_pub'],
            ':precio' => $d['precio'],
            ':notas'  => trim($d['notas'] ?? ''),
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM titulos WHERE id_titulo = :id");
        return $stmt->execute([':id' => $id]);
    }
}
