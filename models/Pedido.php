<?php

class Pedido
{
    private $db;

    public function __construct()
    {
        $this->db = new Db();
    }

    // Crear pedido (array de datos)
    public function save(array $data)
    {
        $sql = "INSERT INTO pedidos
                (usuario_id, provincia, localidad, direccion, coste, estado, fecha, hora)
                VALUES (?, ?, ?, ?, ?, ?, CURDATE(), CURTIME())";

        $this->db->lanzar_consulta($sql, [
            $data['usuario_id'],
            $data['provincia'],
            $data['localidad'],
            $data['direccion'],
            $data['coste'],
            $data['estado']
        ]);

        return $this->db->lanzar_consulta("SELECT LAST_INSERT_ID()")->fetchColumn();
    }

    // Guardar UNA línea de pedido (VARIANTE)
    public function saveLinea(array $data)
    {
        $sql = "INSERT INTO lineas_pedidos (pedido_id, variante_id, unidades)
                VALUES (?, ?, ?)";

        $this->db->lanzar_consulta($sql, [
            $data['pedido_id'],
            $data['variante_id'],
            $data['unidades']
        ]);
    }
    // Obtener un pedido por id
    public function getById($id)
    {
        $sql = "SELECT * FROM pedidos WHERE id = ?";
        $stmt = $this->db->lanzar_consulta($sql, [(int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

// Obtener líneas del pedido (con variantes y productos)
    public function getLineas($pedido_id)
    {
        $sql = "SELECT lp.unidades,
                   v.precio,
                   v.peso_valor,
                   v.peso_unidad,
                   p.nombre AS producto_nombre
            FROM lineas_pedidos lp
            JOIN producto_variantes v ON v.id = lp.variante_id
            JOIN productos p ON p.id = v.producto_id
            WHERE lp.pedido_id = ?";

        $stmt = $this->db->lanzar_consulta($sql, [(int)$pedido_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
// Obtener pedidos de un usuario
    public function getByUsuario($usuario_id)
    {
        $sql = "SELECT *
            FROM pedidos
            WHERE usuario_id = ?
            ORDER BY fecha DESC, hora DESC";

        $stmt = $this->db->lanzar_consulta($sql, [(int)$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener TODOS los pedidos (admin)
    public function getAll()
    {
        $sql = "SELECT p.*, u.nombre AS usuario_nombre
            FROM pedidos p
            JOIN usuarios u ON u.id = p.usuario_id
            ORDER BY p.id DESC";

        $stmt = $this->db->lanzar_consulta($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

// Cambiar estado del pedido
    public function actualizarEstado($pedido_id, $estado)
    {
        $sql = "UPDATE pedidos SET estado = ? WHERE id = ?";
        $this->db->lanzar_consulta($sql, [$estado, $pedido_id]);
    }
    public function getByUsuarioPaginado($usuario_id, $page, $porPagina)
    {
        $offset = ($page - 1) * $porPagina;

        $sql = "SELECT * FROM pedidos 
            WHERE usuario_id = ?
            ORDER BY fecha DESC
            LIMIT $porPagina OFFSET $offset";

        return $this->db->lanzar_consulta($sql, [$usuario_id])
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countByUsuario($usuario_id)
    {
        $sql = "SELECT COUNT(*) as total FROM pedidos WHERE usuario_id = ?";
        return $this->db->lanzar_consulta($sql, [$usuario_id])
            ->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getAllPaginado($limit, $offset)
    {
        $sql = "SELECT 
                p.*,
                u.nombre AS usuario_nombre
            FROM pedidos p
            JOIN usuarios u ON u.id = p.usuario_id
            ORDER BY p.id DESC
            LIMIT $limit OFFSET $offset";

        return $this->db->lanzar_consulta($sql)->fetchAll(PDO::FETCH_ASSOC);
    }


    public function countAll()
    {
        $sql = "SELECT COUNT(*) FROM pedidos";
        return $this->db->lanzar_consulta($sql)->fetchColumn();
    }






}
