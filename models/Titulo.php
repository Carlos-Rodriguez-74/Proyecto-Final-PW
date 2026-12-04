<?php
declare(strict_types=1);

class Titulo
{
    private PDO $db;
    private ?string $id_titulo = null;
    private ?string $titulo = null;
    private ?string $tipo = null;
    private ?string $id_pub = null;
    private ?float $precio = null;
    private ?float $avance = null;
    private ?int $total_ventas = null;
    private ?string $notas = null;
    private ?string $fecha_pub = null;
    private ?string $contrato = null;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, p.nombre_pub,
                    t.precio, t.avance, t.total_ventas, t.notas, t.fecha_pub, t.contrato
             FROM titulos t
             LEFT JOIN publicadores p ON t.id_pub = p.id_pub
             ORDER BY t.titulo ASC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato
             FROM titulos
             WHERE id_titulo = :id_titulo
             LIMIT 1'
        );
        $stmt->execute([':id_titulo' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare(
            'SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub ASC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $datos): bool
    {
        $this->id_titulo = trim((string)($datos['id_titulo'] ?? ''));
        $this->titulo = trim((string)($datos['titulo'] ?? ''));
        $this->tipo = trim((string)($datos['tipo'] ?? 'business'));
        $this->id_pub = trim((string)($datos['id_pub'] ?? ''));
        $this->precio = ($datos['precio'] ?? '') !== '' ? (float)$datos['precio'] : null;
        $this->avance = ($datos['avance'] ?? '') !== '' ? (float)$datos['avance'] : null;
        $this->total_ventas = ($datos['total_ventas'] ?? '') !== '' ? (int)$datos['total_ventas'] : null;
        $this->notas = trim((string)($datos['notas'] ?? ''));
        $fechaInput = trim((string)($datos['fecha_pub'] ?? ''));
        $this->fecha_pub = $fechaInput !== '' ? date('Y-m-d H:i:s', strtotime($fechaInput)) : date('Y-m-d H:i:s');
        $this->contrato = isset($datos['contrato']) && (string)$datos['contrato'] === '1' ? '1' : '0';

        if ($this->id_titulo === '' || $this->titulo === '' || $this->id_pub === '') {
            return false;
        }
        if ($this->precio !== null && $this->precio < 0) {
            return false;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO titulos
                (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
             VALUES
                (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)'
        );

        return $stmt->execute([
            ':id_titulo' => $this->id_titulo,
            ':titulo' => $this->titulo,
            ':tipo' => $this->tipo,
            ':id_pub' => $this->id_pub,
            ':precio' => $this->precio,
            ':avance' => $this->avance,
            ':total_ventas' => $this->total_ventas,
            ':notas' => $this->notas,
            ':fecha_pub' => $this->fecha_pub,
            ':contrato' => $this->contrato,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->titulo = trim((string)($datos['titulo'] ?? ''));
        $this->tipo = trim((string)($datos['tipo'] ?? 'business'));
        $this->id_pub = trim((string)($datos['id_pub'] ?? ''));
        $this->precio = ($datos['precio'] ?? '') !== '' ? (float)$datos['precio'] : null;
        $this->avance = ($datos['avance'] ?? '') !== '' ? (float)$datos['avance'] : null;
        $this->total_ventas = ($datos['total_ventas'] ?? '') !== '' ? (int)$datos['total_ventas'] : null;
        $this->notas = trim((string)($datos['notas'] ?? ''));
        $fechaInput = trim((string)($datos['fecha_pub'] ?? ''));
        $this->fecha_pub = $fechaInput !== '' ? date('Y-m-d H:i:s', strtotime($fechaInput)) : date('Y-m-d H:i:s');
        $this->contrato = isset($datos['contrato']) && (string)$datos['contrato'] === '1' ? '1' : '0';

        if ($id === '' || $this->titulo === '' || $this->id_pub === '') {
            return false;
        }
        if ($this->precio !== null && $this->precio < 0) {
            return false;
        }

        $stmt = $this->db->prepare(
            'UPDATE titulos SET
                titulo = :titulo,
                tipo = :tipo,
                id_pub = :id_pub,
                precio = :precio,
                avance = :avance,
                total_ventas = :total_ventas,
                notas = :notas,
                fecha_pub = :fecha_pub,
                contrato = :contrato
             WHERE id_titulo = :id_titulo'
        );

        return $stmt->execute([
            ':id_titulo' => $id,
            ':titulo' => $this->titulo,
            ':tipo' => $this->tipo,
            ':id_pub' => $this->id_pub,
            ':precio' => $this->precio,
            ':avance' => $this->avance,
            ':total_ventas' => $this->total_ventas,
            ':notas' => $this->notas,
            ':fecha_pub' => $this->fecha_pub,
            ':contrato' => $this->contrato,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id_titulo');
        return $stmt->execute([':id_titulo' => $id]);
    }
}