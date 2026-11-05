<?php

namespace App\Controllers\Admin;

include_once __DIR__ . '/../../models/Admin/Roles.php';
include_once __DIR__ . '/../../models/Admin/Usuarios.php';
include_once __DIR__ . '/../../models/Admin/ventas.php';

use Core\Controller;
use App\Models\Admin\Roles;
use App\Models\Admin\Usuarios;
use App\Models\Admin\Ventas;

// Controlador de usuarios para el administrador
class UsuariosController extends Controller
{
    // Modelo de roles
    protected $rolesModel;
    // Modelo de usuarios
    protected $usuariosModel;
    // Modelo de ventas
    protected $ventasModel;

    // Constructor
    public function __construct()
    {
        // Inicializa el modelo de roles
        $this->rolesModel = new Roles();
        // Inicializa el modelo de usuarios
        $this->usuariosModel = new Usuarios();
        // Inicializa el modelo de ventas
        $this->ventasModel = new Ventas();
    }

    // Muestra el listado de usuarios
    public function index()
    {
        $usuarios = $this->usuariosModel->buscar();

        // Carga la vista principal de usuarios
        $this->view('admin/usuarios/index', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'Usuarios',
            'usuarios'  => $usuarios
        ]);
        exit;
    }

    // Muestra el formulario para crear un nuevo usuario
    public function nuevo()
    {
        // Roles dinámicos de la base de datos
        $roles = $this->rolesModel->roles_selec();
        // Carga la vista del formulario
        $this->view('admin/usuarios/nuevo', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'Nuevo Usuario',
            'roles'     => $roles
        ]);
        exit;
    }

    // FUNCION PARA GUARDAR 
    public function guardar()
    {
        $data = $_POST;
        if (!empty($data['rol']) && !empty($data['nombre']) && !empty($data['apellidos']) && !empty($data['email']) && !empty($data['password'])) {

            // Verificar si el correo ya está registrado
            if ($this->usuariosModel->existeEmail($data['email'])) {
                $_SESSION['flash_error'] = 'El correo electrónico ya se encuentra registrado';
                header('Location: ' . BASE_URL . '/admin/usuarios/nuevo');
                exit;
            }

            $resultado = $this->usuariosModel->registar($data);
            if ($resultado) {
                // Notificar al usuario que se registró correctamente
                $_SESSION['flash_success'] = 'Usuario registrado correctamente';
                header('Location: ' . BASE_URL . '/admin/usuarios/nuevo');
                exit;
            } else {
                // Notificar al usuario que hubo un error
                $_SESSION['flash_error'] = 'Error al registrar el usuario';
                header('Location: ' . BASE_URL . '/admin/usuarios/nuevo');
                exit;
            }
        } else {
            $_SESSION['flash_error'] = 'Todos los campos obligatorios deben ser completados';
            header('Location: ' . BASE_URL . '/admin/usuarios/nuevo');
            exit;
        }
    }

    // Metodo editar
    public function editar($id)
    {
        // Buscar un usuario por id en la base de datos
        $usuario = $this->usuariosModel->ver((int)$id);

        if (!$usuario) {
            $_SESSION['flash_error'] = 'Usuario no encontrado';
            header('Location: ' . BASE_URL . '/admin/usuarios');
            exit;
        }

        // Si ocurrió un error previo al guardar, mantener la información editada
        if (isset($_SESSION['form_usuario_editar'][$id])) {
            $dataEditada = $_SESSION['form_usuario_editar'][$id];
            $usuario['rol_id']    = $dataEditada['rol'] ?? $usuario['rol_id'];
            $usuario['nombre']    = $dataEditada['nombre'] ?? $usuario['nombre'];
            $usuario['apellidos'] = $dataEditada['apellidos'] ?? $usuario['apellidos'];
            $usuario['email']     = $dataEditada['email'] ?? $usuario['email'];
            $usuario['telefono']  = $dataEditada['telefono'] ?? $usuario['telefono'];
            if (isset($dataEditada['estado'])) {
                $usuario['activo'] = $dataEditada['estado'];
            }
        }

        // Estos roles se utilizan para llenar el selector del formulario
        $roles = $this->rolesModel->roles_selec();

        // Envía a la vista los datos necesarios para renderizar el formulario
        $this->view('admin/usuarios/editar', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'Editar Usuario',
            'roles'     => $roles,
            'usuario'   => $usuario
        ]);
        exit;
    }

    // Metodo actualizar
    public function actualizar()
    {
        $data = $_POST;
        $id = $data['id'] ?? null;

        if (!empty($data['rol']) && !empty($data['nombre']) && !empty($data['apellidos']) && !empty($data['email'])) {
            // Verificar si el correo ya está registrado por otro usuario
            if ($id && $this->usuariosModel->existeEmail($data['email'], $id)) {
                if ($id) {
                    $_SESSION['form_usuario_editar'][$id] = $data;
                }
                $_SESSION['flash_error'] = 'El correo electrónico ya está registrado por otro usuario';
                $redirect = BASE_URL . '/admin/usuarios/editar/' . $id;
                header('Location: ' . $redirect);
                exit;
            }

            // Actualizar el usuario en la base de datos
            $respuesta = $this->usuariosModel->actualizar($data);
            if ($respuesta) {
                // Si se actualizó correctamente, eliminamos la información guardada en sesión
                if ($id && isset($_SESSION['form_usuario_editar'][$id])) {
                    unset($_SESSION['form_usuario_editar'][$id]);
                }
                // Notificar al usuario que el usuario se guardó correctamente
                $_SESSION['flash_success'] = "Usuario actualizado correctamente";
                // Redirección a la lista de usuarios
                header('Location: ' . BASE_URL . '/admin/usuarios');
                exit;
            } else {
                // Notificar al usuario que hubo un error al guardar el usuario y mantener los datos editados
                if ($id) {
                    $_SESSION['form_usuario_editar'][$id] = $data;
                }
                $_SESSION['flash_error'] = "Error al actualizar el usuario";
                $redirect = $id ? (BASE_URL . '/admin/usuarios/editar/' . $id) : ($_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/admin/usuarios'));
                header('Location: ' . $redirect);
                exit;
            }
        } else {
            // Si hay campos vacíos, guardar datos editados en sesión y notificar
            if ($id) {
                $_SESSION['form_usuario_editar'][$id] = $data;
            }
            $_SESSION['flash_error'] = "Error: Campos vacíos";
            $redirect = $id ? (BASE_URL . '/admin/usuarios/editar/' . $id) : ($_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/admin/usuarios'));
            header('Location: ' . $redirect);
            exit;
        }
    }

    public function eliminar($id)
    {
        $ventas = $this->ventasModel->ver_ventas_por_usuario((int)$id);
        if ($ventas) {
            $_SESSION['flash_error'] = "No se puede eliminar el usuario porque tiene ventas asociadas";
            header('Location: ' . BASE_URL . '/admin/usuarios');
        } else {
            $eliminar = $this->usuariosModel->eliminar((int)$id);
            if ($eliminar) {
                $_SESSION['flash_success'] = "Usuario eliminado correctamente";
                header('Location: ' . BASE_URL . '/admin/usuarios');
            } else {
                $_SESSION['flash_error'] = "Error al eliminar el usuario";
                header('Location: ' . BASE_URL . '/admin/usuarios');
            }
        }
    }
}
