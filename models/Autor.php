<?php
class Autor {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function obtenerTodos(): array {
        return $this->conn->query("SELECT * FROM autores ORDER BY apellido ASC, nombre ASC")->fetchAll();
    }

    public function obtenerPorId(string $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM autores WHERE id_autor = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function crear(array $datos): bool {
        $id = trim($datos['id_autor'] ?? '');
        $apellido = trim($datos['apellido'] ?? '');
        $nombre = trim($datos['nombre'] ?? '');

        if ($id === '' || $apellido === '' || $nombre === '') {
            throw new Exception("El ID, nombre y apellido del autor son obligatorios.");
        }
        if ($this->obtenerPorId($id)) {
            throw new Exception("Ya existe un autor con el ID '$id'.");
        }

        $sql = "INSERT INTO autores (id_autor, apellido, nombre, telefono, direccion, ciudad, estado, pais, cod_postal)
                VALUES (:id, :apellido, :nombre, :telefono, :direccion, :ciudad, :estado, :pais, :postal)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'        => substr($id, 0, 11),
            ':apellido'  => substr($apellido, 0, 15),
            ':nombre'    => substr($nombre, 0, 15),
            ':telefono'  => substr(trim($datos['telefono'] ?? ''), 0, 12),
            ':direccion' => substr(trim($datos['direccion'] ?? ''), 0, 20),
            ':ciudad'    => substr(trim($datos['ciudad'] ?? ''), 0, 15),
            ':estado'    => strtoupper(substr(trim($datos['estado'] ?? ''), 0, 2)),
            ':pais'      => strtoupper(substr(trim($datos['pais'] ?? 'DOM'), 0, 3)),
            ':postal'    => (int)($datos['cod_postal'] ?? 0),
        ]);
    }

    public function actualizar(string $id, array $datos): bool {
        $apellido = trim($datos['apellido'] ?? '');
        $nombre = trim($datos['nombre'] ?? '');
        if ($apellido === '' || $nombre === '') {
            throw new Exception("El nombre y apellido del autor son obligatorios.");
        }

        $sql = "UPDATE autores SET apellido = :apellido, nombre = :nombre, telefono = :telefono,
                direccion = :direccion, ciudad = :ciudad, estado = :estado, pais = :pais, cod_postal = :postal
                WHERE id_autor = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'        => $id,
            ':apellido'  => substr($apellido, 0, 15),
            ':nombre'    => substr($nombre, 0, 15),
            ':telefono'  => substr(trim($datos['telefono'] ?? ''), 0, 12),
            ':direccion' => substr(trim($datos['direccion'] ?? ''), 0, 20),
            ':ciudad'    => substr(trim($datos['ciudad'] ?? ''), 0, 15),
            ':estado'    => strtoupper(substr(trim($datos['estado'] ?? ''), 0, 2)),
            ':pais'      => strtoupper(substr(trim($datos['pais'] ?? 'DOM'), 0, 3)),
            ':postal'    => (int)($datos['cod_postal'] ?? 0),
        ]);
    }

    public function eliminar(string $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM autores WHERE id_autor = :id");
        return $stmt->execute([':id' => $id]);
    }
}
