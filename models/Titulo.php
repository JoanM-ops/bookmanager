<?php
class Titulo {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function obtenerTodos(): array {
        $sql = "SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function obtenerPorId(string $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM titulos WHERE id_titulo = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function obtenerPublicadores(): array {
        return $this->conn->query("SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub ASC")->fetchAll();
    }

    private function publicadorExiste(string $idPub): bool {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM publicadores WHERE id_pub = :id");
        $stmt->execute([':id' => $idPub]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function crear(array $datos): bool {
        $id = strtoupper(trim($datos['id_titulo'] ?? ''));
        $titulo = trim($datos['titulo'] ?? '');
        $idPub = trim($datos['id_pub'] ?? '');

        if ($id === '' || $titulo === '') {
            throw new Exception("El ID y el nombre del libro son obligatorios.");
        }
        if ($this->obtenerPorId($id)) {
            throw new Exception("Ya existe un título con el ID '$id'.");
        }
        if (!$this->publicadorExiste($idPub)) {
            throw new Exception("La editorial seleccionada no es válida.");
        }

        $precio = ($datos['precio'] ?? '') === '' ? null : (float)$datos['precio'];
        $avance = ($datos['avance'] ?? '') === '' ? null : (float)$datos['avance'];
        $ventas = ($datos['total_ventas'] ?? '') === '' ? null : (int)$datos['total_ventas'];
        $tipo   = trim($datos['tipo'] ?? '') !== '' ? trim($datos['tipo']) : 'UNDECIDED';
        $fecha  = !empty($datos['fecha_pub']) ? $datos['fecha_pub'] . ' 12:00:00' : date('Y-m-d H:i:s');

        $sql = "INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES (:id, :titulo, :tipo, :id_pub, :precio, :avance, :ventas, :notas, :fecha, :contrato)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'       => substr($id, 0, 6),
            ':titulo'   => substr($titulo, 0, 60),
            ':tipo'     => substr($tipo, 0, 15),
            ':id_pub'   => $idPub,
            ':precio'   => $precio,
            ':avance'   => $avance,
            ':ventas'   => $ventas,
            ':notas'    => substr(trim($datos['notas'] ?? ''), 0, 255),
            ':fecha'    => $fecha,
            ':contrato' => ($datos['contrato'] ?? '1') === '0' ? '0' : '1',
        ]);
    }

    public function actualizar(string $id, array $datos): bool {
        $titulo = trim($datos['titulo'] ?? '');
        $idPub = trim($datos['id_pub'] ?? '');

        if ($titulo === '') {
            throw new Exception("El nombre del libro es obligatorio.");
        }
        if (!$this->publicadorExiste($idPub)) {
            throw new Exception("La editorial seleccionada no es válida.");
        }

        $precio = ($datos['precio'] ?? '') === '' ? null : (float)$datos['precio'];
        $avance = ($datos['avance'] ?? '') === '' ? null : (float)$datos['avance'];
        $ventas = ($datos['total_ventas'] ?? '') === '' ? null : (int)$datos['total_ventas'];
        $tipo   = trim($datos['tipo'] ?? '') !== '' ? trim($datos['tipo']) : 'UNDECIDED';
        $fecha  = !empty($datos['fecha_pub']) ? $datos['fecha_pub'] . ' 12:00:00' : date('Y-m-d H:i:s');

        $sql = "UPDATE titulos SET titulo = :titulo, tipo = :tipo, id_pub = :id_pub, precio = :precio,
                avance = :avance, total_ventas = :ventas, notas = :notas, fecha_pub = :fecha, contrato = :contrato
                WHERE id_titulo = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'       => $id,
            ':titulo'   => substr($titulo, 0, 60),
            ':tipo'     => substr($tipo, 0, 15),
            ':id_pub'   => $idPub,
            ':precio'   => $precio,
            ':avance'   => $avance,
            ':ventas'   => $ventas,
            ':notas'    => substr(trim($datos['notas'] ?? ''), 0, 255),
            ':fecha'    => $fecha,
            ':contrato' => ($datos['contrato'] ?? '1') === '0' ? '0' : '1',
        ]);
    }

    public function eliminar(string $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM titulos WHERE id_titulo = :id");
        return $stmt->execute([':id' => $id]);
    }
}
