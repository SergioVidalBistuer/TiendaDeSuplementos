<?php

require_once __DIR__ . '/../config/Db.php';

class Categoria
{
    private $db;

    public function __construct()
    {
        // Creamos la conexión
        $this->db = new Db();
    }

    // Obtener todas las categorías
    public function getAll()
    {
        $sql = "SELECT * FROM categorias ORDER BY nombre ASC";
        $sentencia = $this->db->lanzar_consulta($sql);
        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }

    //mostrar los productos de una categoria (para admin)
    public function getById($id)
    {
        $sql = "SELECT * FROM categorias WHERE id = ?";
        $stmt = $this->db->lanzar_consulta($sql, [(int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($nombre)
    {
        $sql = "INSERT INTO categorias (nombre) VALUES (?)";
        $this->db->lanzar_consulta($sql, [$nombre]);
    }

    //eliminar una categoria (para admin)
    public function eliminar($id)
    {
        $sql = "DELETE FROM categorias WHERE id = ?";
        $this->db->lanzar_consulta($sql, [$id]);
    }




}
