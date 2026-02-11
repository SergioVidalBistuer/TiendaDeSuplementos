<?php

require_once __DIR__ . '/../config/Db.php';

class Producto
{
    private $db;

    public function __construct()
    {
        $this->db = new Db();
    }

    // Obtener productos de una categoría
    public function getByCategoria($categoria_id)
    {
        $sql = "SELECT * FROM productos WHERE categoria_id = ? ORDER BY id DESC";
        $sentencia = $this->db->lanzar_consulta($sql, [$categoria_id]);
        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM productos WHERE id = ?";
        $sentencia = $this->db->lanzar_consulta($sql, [$id]);
        return $sentencia->fetch(PDO::FETCH_ASSOC);
    }

     //Paginación
    // Contar productos por categoría
    public function countByCategoria($categoria_id)
    {
        $sql = "SELECT COUNT(*) FROM productos WHERE categoria_id = ?";
        return $this->db->lanzar_consulta($sql, [(int)$categoria_id])->fetchColumn();
    }

    // Obtener productos paginados por categoría
    public function getByCategoriaLimit($categoria_id, $limit, $offset)
    {
        $sql = "SELECT *
            FROM productos
            WHERE categoria_id = ?
            ORDER BY id DESC
            LIMIT $limit OFFSET $offset";

        $stmt = $this->db->lanzar_consulta($sql, [(int)$categoria_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getDestacados($limit = 6)
    {
        $limit = (int)$limit; // seguridad

        $sql = "SELECT *
            FROM productos
            ORDER BY fecha DESC
            LIMIT $limit";

        $stmt = $this->db->lanzar_consulta($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDestacadosMixtos($limit = 12)
    {
        $limit = (int)$limit;

        $sql = "SELECT *
            FROM productos
            ORDER BY RAND()
            LIMIT $limit";

        $stmt = $this->db->lanzar_consulta($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll()
    {
        $sql = "SELECT p.*, c.nombre AS categoria
            FROM productos p
            JOIN categorias c ON c.id = p.categoria_id
            ORDER BY p.id DESC";

        $stmt = $this->db->lanzar_consulta($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // inserta producto en base de datos (admin)
    public function crear($data)
    {
        $sql = "INSERT INTO productos
            (categoria_id, nombre, descripcion, precio, stock, fecha)
            VALUES (?, ?, ?, ?, ?, CURDATE())";

        $this->db->lanzar_consulta($sql, [
            $data['categoria_id'],
            $data['nombre'],
            $data['descripcion'],
            $data['precio'],
            $data['stock']
        ]);
    }

    public function getByIdEditar($id)
    {
        $sql = "SELECT * FROM productos WHERE id = ?";
        $stmt = $this->db->lanzar_consulta($sql, [(int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($data)
    {
        $sql = "UPDATE productos SET
                nombre = ?,
                descripcion = ?,
                precio = ?,
                stock = ?
            WHERE id = ?";

        $this->db->lanzar_consulta($sql, [
            $data['nombre'],
            $data['descripcion'],
            $data['precio'],
            $data['stock'],
            $data['id']
        ]);
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM productos WHERE id = ?";
        $this->db->lanzar_consulta($sql, [(int)$id]);
    }

    public function buscar($texto)
    {
        $sql = "SELECT * FROM productos
            WHERE nombre LIKE ?
               OR descripcion LIKE ?
            ORDER BY nombre ASC";

        $like = '%' . $texto . '%';

        return $this->db->lanzar_consulta($sql, [$like, $like])
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    // Productos por categoría con paginación
    public function getByCategoriaPaginado($categoria_id, $limit, $offset)
    {
        $sql = "SELECT * FROM productos
            WHERE categoria_id = ?
            ORDER BY id DESC
            LIMIT $limit OFFSET $offset";

        return $this->db->lanzar_consulta($sql, [$categoria_id])
            ->fetchAll(PDO::FETCH_ASSOC);
    }



}
