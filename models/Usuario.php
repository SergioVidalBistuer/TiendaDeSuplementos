<?php

require_once __DIR__ . '/../config/Db.php';

class Usuario
{
    private $db;

    public function __construct()
    {
        $this->db = new Db();
    }

    // Registro de usuario normal (hash)
    public function register($nombre, $apellidos, $email, $password)
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $sql = "INSERT INTO usuarios (nombre, apellidos, email, password, rol)
                VALUES (?, ?, ?, ?, 'user')";

        $this->db->lanzar_consulta($sql, [
            $nombre,
            $apellidos,
            $email,
            $hash
        ]);
    }

    // LOGIN MIXTO
    public function login($email, $password)
    {
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = $this->db->lanzar_consulta($sql, [$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            return false;
        }

        // 👉 ADMIN (texto plano)
        if ($usuario['rol'] === 'admin') {
            if ($password === $usuario['password']) {
                return $usuario;
            }
            return false;
        }

        // 👉 USUARIO NORMAL (hash)
        if (password_verify($password, $usuario['password'])) {
            return $usuario;
        }

        return false;
    }

    // ======================
    // ADMIN - USUARIOS
    // ======================

    public function getAll()
    {
        $sql = "SELECT * FROM usuarios";
        return $this->db->lanzar_consulta($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crearAdmin($data)
    {
        // el admin creado desde panel SÍ va con hash
        $hash = password_hash($data['password'], PASSWORD_BCRYPT);

        $sql = "INSERT INTO usuarios (nombre, apellidos, email, password, rol)
                VALUES (?, ?, ?, ?, ?)";

        $this->db->lanzar_consulta($sql, [
            $data['nombre'],
            $data['apellidos'],
            $data['email'],
            $hash,
            $data['rol']
        ]);
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM usuarios WHERE id = ?";
        $this->db->lanzar_consulta($sql, [$id]);
    }
}
