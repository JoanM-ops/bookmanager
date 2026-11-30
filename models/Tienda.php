<?php
class Tienda {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function obtenerTodos(): array {
        $stmt = $this->conn->query("SELECT * FROM tiendas ORDER BY nombre_tienda ASC");
        return $stmt->fetchAll();
    }

    public function obtenerPorId(string $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM tiendas WHERE id_tienda = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function crear(array $datos): bool {
        $id = strtoupper(trim($datos['id_tienda'] ?? ''));
        $nombre = trim($datos['nombre_tienda'] ?? '');
        if ($id === '' || $nombre === '') {
            throw new Exception("El ID y el nombre de la tienda son obligatorios.");
        }
        if ($this->obtenerPorId($id)) {
            throw new Exception("Ya existe una tienda con el ID '$id'.");
        }

        $sql = "INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES (:id, :nombre, :direccion, :ciudad, :estado, :pais, :postal, :terminos)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'        => substr($id, 0, 4),
            ':nombre'    => substr($nombre, 0, 40),
            ':direccion' => substr(trim($datos['direcc_tienda'] ?? ''), 0, 40),
            ':ciudad'    => substr(trim($datos['ciudad'] ?? ''), 0, 15),
            ':estado'    => strtoupper(substr(trim($datos['estado'] ?? ''), 0, 2)),
            ':pais'      => strtoupper(substr(trim($datos['pais'] ?? 'DOM'), 0, 3)),
            ':postal'    => substr(trim($datos['cod_postal'] ?? ''), 0, 5),
            ':terminos'  => substr(trim($datos['terminos'] ?? 'Net 30'), 0, 6),
        ]);
    }

    public function actualizar(string $id, array $datos): bool {
        $nombre = trim($datos['nombre_tienda'] ?? '');
        if ($nombre === '') {
            throw new Exception("El nombre de la tienda es obligatorio.");
        }

        $sql = "UPDATE tiendas SET nombre_tienda = :nombre, direcc_tienda = :direccion, ciudad = :ciudad,
                estado = :estado, pais = :pais, cod_postal = :postal, terminos = :terminos
                WHERE id_tienda = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'        => $id,
            ':nombre'    => substr($nombre, 0, 40),
            ':direccion' => substr(trim($datos['direcc_tienda'] ?? ''), 0, 40),
            ':ciudad'    => substr(trim($datos['ciudad'] ?? ''), 0, 15),
            ':estado'    => strtoupper(substr(trim($datos['estado'] ?? ''), 0, 2)),
            ':pais'      => strtoupper(substr(trim($datos['pais'] ?? 'DOM'), 0, 3)),
            ':postal'    => substr(trim($datos['cod_postal'] ?? ''), 0, 5),
            ':terminos'  => substr(trim($datos['terminos'] ?? 'Net 30'), 0, 6),
        ]);
    }

    public function eliminar(string $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM tiendas WHERE id_tienda = :id");
        return $stmt->execute([':id' => $id]);
    }
}
