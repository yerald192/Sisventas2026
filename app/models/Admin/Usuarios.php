<?php

namespace App\Models\Admin;

use Core\Model;
use PDO;

class Usuarios extends Model
{
    protected $table = 'usuarios';

    public function registar($data)
    {
        $sql = "INSERT INTO {$this->table} (rol_id, nombre, apellidos, email, password_hash, telefono) VALUES (:rol_id, :nombre, :apellidos, :email, :password_hash, :telefono)";
        $params = [
            ':rol_id'        => $data['rol'],
            ':nombre'        => $data['nombre'],
            ':apellidos'     => $data['apellidos'],
            ':email'         => $data['email'],
            ':password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
            ':telefono'      => !empty($data['telefono']) ? $data['telefono'] : null
        ];
        $preparado = self::$db->prepare($sql);
        return $preparado->execute($params);
    }

    public function registrar($data)
    {
        return $this->registar($data);
    }

    public function buscar()
    {
        $sql = "SELECT u.*, r.nombre as rol_nombre FROM {$this->table} u INNER JOIN roles r ON u.rol_id = r.id ORDER BY u.id DESC";
        $preparado = self::$db->prepare($sql);
        $preparado->execute();
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ver(Int $id)
    {
        $params = [':id' => $id];
        $sql = "SELECT * FROM {$this->table} WHERE id=:id";
        $preparado = self::$db->prepare($sql);
        $preparado->execute($params);
        return $preparado->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($data)
    {
        $params = [
            ':rol_id'    => $data['rol'],
            ':nombre'    => $data['nombre'],
            ':apellidos' => $data['apellidos'],
            ':email'     => $data['email'],
            ':telefono'  => !empty($data['telefono']) ? $data['telefono'] : null,
            ':activo'    => $data['estado'],
            ':id'        => $data['id']
        ];

        if (!empty($data['password'])) {
            $sql = "UPDATE {$this->table} SET rol_id=:rol_id, nombre=:nombre, apellidos=:apellidos, email=:email, password_hash=:password_hash, telefono=:telefono, activo=:activo WHERE id=:id";
            $params[':password_hash'] = password_hash($data['password'], PASSWORD_BCRYPT);
        } else {
            $sql = "UPDATE {$this->table} SET rol_id=:rol_id, nombre=:nombre, apellidos=:apellidos, email=:email, telefono=:telefono, activo=:activo WHERE id=:id";
        }

        $preparado = self::$db->prepare($sql);
        return $preparado->execute($params);
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id=:id";
        $params = [':id' => $id];
        $preparado = self::$db->prepare($sql);
        return $preparado->execute($params);
    }

    public function existeEmail($email, $exceptId = null)
    {
        $sql = "SELECT id FROM {$this->table} WHERE email = :email";
        $params = [':email' => $email];
        if ($exceptId !== null) {
            $sql .= " AND id != :id";
            $params[':id'] = (int)$exceptId;
        }
        $preparado = self::$db->prepare($sql);
        $preparado->execute($params);
        return (bool)$preparado->fetch(PDO::FETCH_ASSOC);
    }
    
}

