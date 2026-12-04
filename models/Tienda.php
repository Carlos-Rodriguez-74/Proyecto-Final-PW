<?php
declare(strict_types=1);

class Tienda
{
    private PDO $db;
    private ?string $id_tienda = null;
    private ?string $nombre_tienda = null;
    private ?string $direcc_tienda = null;
    private ?string $ciudad = null;
    private ?string $estado = null;
    private ?string $pais = null;
    private ?string $cod_postal = null;
    private ?string $terminos = null;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
             FROM tiendas
             ORDER BY nombre_tienda ASC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
             FROM tiendas
             WHERE id_tienda = :id_tienda
             LIMIT 1'
        );
        $stmt->execute([':id_tienda' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $datos): bool
    {
        $this->id_tienda = trim((string)($datos['id_tienda'] ?? ''));
        $this->nombre_tienda = trim((string)($datos['nombre_tienda'] ?? ''));
        $this->direcc_tienda = trim((string)($datos['direcc_tienda'] ?? ''));
        $this->ciudad = trim((string)($datos['ciudad'] ?? ''));
        $this->estado = strtoupper(trim((string)($datos['estado'] ?? '')));
        $this->pais = strtoupper(trim((string)($datos['pais'] ?? 'USA')));
        $this->cod_postal = trim((string)($datos['cod_postal'] ?? ''));
        $this->terminos = trim((string)($datos['terminos'] ?? 'Net 30'));

        if ($this->id_tienda === '' || $this->nombre_tienda === '') {
            return false;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO tiendas
                (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
             VALUES
                (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)'
        );

        return $stmt->execute([
            ':id_tienda' => $this->id_tienda,
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad' => $this->ciudad,
            ':estado' => $this->estado,
            ':pais' => $this->pais,
            ':cod_postal' => $this->cod_postal,
            ':terminos' => $this->terminos,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->nombre_tienda = trim((string)($datos['nombre_tienda'] ?? ''));
        $this->direcc_tienda = trim((string)($datos['direcc_tienda'] ?? ''));
        $this->ciudad = trim((string)($datos['ciudad'] ?? ''));
        $this->estado = strtoupper(trim((string)($datos['estado'] ?? '')));
        $this->pais = strtoupper(trim((string)($datos['pais'] ?? 'USA')));
        $this->cod_postal = trim((string)($datos['cod_postal'] ?? ''));
        $this->terminos = trim((string)($datos['terminos'] ?? 'Net 30'));

        if ($id === '' || $this->nombre_tienda === '') {
            return false;
        }

        $stmt = $this->db->prepare(
            'UPDATE tiendas SET
                nombre_tienda = :nombre_tienda,
                direcc_tienda = :direcc_tienda,
                ciudad = :ciudad,
                estado = :estado,
                pais = :pais,
                cod_postal = :cod_postal,
                terminos = :terminos
             WHERE id_tienda = :id_tienda'
        );

        return $stmt->execute([
            ':id_tienda' => $id,
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad' => $this->ciudad,
            ':estado' => $this->estado,
            ':pais' => $this->pais,
            ':cod_postal' => $this->cod_postal,
            ':terminos' => $this->terminos,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id_tienda');
        return $stmt->execute([':id_tienda' => $id]);
    }
}