<?php

require_once __DIR__ . '/../config/Db.php';

class Variante
{
    private $db;

    public function __construct()
    {
        $this->db = new Db();
    }

    // Variantes de un productos (pesos)
    public function getByProducto($producto_id)
    {
        $sql = "SELECT * FROM producto_variantes
                WHERE producto_id = ?
                ORDER BY peso_unidad DESC, peso_valor ASC";
        $stmt = $this->db->lanzar_consulta($sql, [(int)$producto_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener 1 variante por id (para el carrito)
    public function getById($id)
    {
        $sql = "SELECT v.*, p.nombre AS producto_nombre
                FROM producto_variantes v
                JOIN productos p ON p.id = v.producto_id
                WHERE v.id = ?";
        $stmt = $this->db->lanzar_consulta($sql, [(int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
