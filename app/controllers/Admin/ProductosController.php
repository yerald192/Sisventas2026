<?php

namespace App\Controllers\Admin;

include_once __DIR__ . '/../../models/Admin/ventas.php';
include_once __DIR__ . '/../../models/Admin/productos.php';
include_once __DIR__ . '/../../models/Admin/ventas.php';


use Core\Controller;
use App\Models\Admin\Categorias;
use App\Models\Admin\Productos;
use App\Models\Admin\Ventas;

// Controlador de productos para el administrador
class ProductosController extends Controller
{
    // Modelo de categorías
    protected $categoriasModel;
    // Modelo de productos
    protected $productosModel;
    // Modelo de ventas
    protected $ventasModel;

    // Constructor
    public function __construct()
    {
        // Inicializa el modelo de categorías
        $this->categoriasModel = new Categorias();
        // Inicializa el modelo de productos
        $this->productosModel = new Productos();
        // Inicializa el modelo de ventas
        $this->ventasModel = new Ventas();
    }

    // Muestra el listado de productos
    public function index()
    {
        $productos = $this->productosModel->buscar();

        // Carga la vista principal de productos
        $this->view('admin/productos/index', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'Productos',
            'productos' => $productos
        ]);
        exit;
    }

    // Muestra el formulario para crear un nuevo producto
    public function nuevo()
    {
        //categoria dinamica de la base de datos
        $categorias = $this->categoriasModel->categorias_selec();
        // Carga la vista del formulario
        $this->view('admin/productos/nuevo', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'Nuevo Producto',
            'categorias' => $categorias
        ]);
        exit;
    }

    //FUNCION PARA GUARDAR 
    public function guardar()
    {
        $data = $_POST;
        if (!empty($data['categoria']) && !empty($data['codigo']) && !empty($data['nombre']) && !empty($data['descripcion']) && !empty($data['precio']) && !empty($data['stock'])) {

            $resultado = $this->productosModel->registar($data);
            if ($resultado) {
                // Notificar al usuario que se registró correctamente
                $_SESSION['flash_success'] = 'Producto registrado correctamente';
                header('Location: ' . BASE_URL . '/admin/productos/nuevo');
                exit;
            } else {
                // Notificar al usuario que hubo un error
                $_SESSION['flash_error'] = 'Error al registrar el producto';
                header('Location: ' . BASE_URL . '/admin/productos/nuevo');
                exit;
            }
        } else {
            $_SESSION['flash_error'] = 'Todos los campos son obligatorios';
            header('Location: ' . BASE_URL . '/admin/productos/nuevo');
            exit;
        }
    }
    // Metodo editar
    public function editar($id)
    {
        // Buscar un producto por id en la base de datos
        $producto = $this->productosModel->ver((int)$id);

        if (!$producto) {
            $_SESSION['flash_error'] = 'Producto no encontrado';
            header('Location: ' . BASE_URL . '/admin/productos');
            exit;
        }

        // Si ocurrió un error previo al guardar, mantener la información editada
        if (isset($_SESSION['form_producto_editar'][$id])) {
            $dataEditada = $_SESSION['form_producto_editar'][$id];
            $producto['categoria_id'] = $dataEditada['categoria'] ?? $producto['categoria_id'];
            $producto['codigo_sku']   = $dataEditada['codigo'] ?? $producto['codigo_sku'];
            $producto['nombre']       = $dataEditada['nombre'] ?? $producto['nombre'];
            $producto['descripcion']  = $dataEditada['descripcion'] ?? $producto['descripcion'];
            $producto['precio_venta'] = $dataEditada['precio'] ?? $producto['precio_venta'];
            $producto['stock_actual'] = $dataEditada['stock'] ?? $producto['stock_actual'];
            if (isset($dataEditada['estado'])) {
                $producto['activo']   = $dataEditada['estado'];
            }
        }

        // Estas categorías se utilizan para llenar el selector del formulario
        $categorias = $this->categoriasModel->categorias_selec();

        // Envía a la vista los datos necesarios para renderizar el formulario
        $this->view('admin/productos/editar', [
            'isAdmin'    => true,
            'module'     => 'admin',
            'pageTitle'  => 'Editar Producto',
            'categorias' => $categorias,
            'producto'   => $producto
        ]);
        exit;
    }

    // Metodo actualizar
    public function actualizar()
    {
        $data = $_POST;
        $id = $data['id'] ?? null;

        if (!empty($data['categoria']) && !empty($data['codigo']) && !empty($data['nombre']) && !empty($data['descripcion']) && !empty($data['precio']) && !empty($data['stock'])) {
            // Actualizar el producto en la base de datos
            $respuesta = $this->productosModel->actualizar($data);
            if ($respuesta) {
                // Si se actualizó correctamente, eliminamos la información guardada en sesión
                if ($id && isset($_SESSION['form_producto_editar'][$id])) {
                    unset($_SESSION['form_producto_editar'][$id]);
                }
                // Notificar al usuario que el producto se guardó correctamente
                $_SESSION['flash_success'] = "Producto actualizado correctamente";
                // Redirección a la lista de productos
                header('Location: ' . BASE_URL . '/admin/productos');
                exit;
            } else {
                // Notificar al usuario que hubo un error al guardar el producto y mantener los datos editados
                if ($id) {
                    $_SESSION['form_producto_editar'][$id] = $data;
                }
                $_SESSION['flash_error'] = "Error al actualizar el producto";
                $redirect = $id ? (BASE_URL . '/admin/productos/editar/' . $id) : ($_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/admin/productos'));
                header('Location: ' . $redirect);
                exit;
            }
        } else {
            // Si hay campos vacíos, guardar datos editados en sesión y notificar
            if ($id) {
                $_SESSION['form_producto_editar'][$id] = $data;
            }
            $_SESSION['flash_error'] = "Error: Campos vacíos";
            $redirect = $id ? (BASE_URL . '/admin/productos/editar/' . $id) : ($_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/admin/productos'));
            header('Location: ' . $redirect);
            exit;
        }
    }
    public function eliminar($id)
    {
        $detalle_ventas = $this->ventasModel->ver_detalle_ventas_Id_producto($id);
        if ($detalle_ventas) {
            $_SESSION['flash_error'] = "No se puede eliminar el producto porque tiene ventas asociadas";
            header('Location: ' . BASE_URL . '/admin/productos');
        } else {
            $eliminar = $this->productosModel->eliminar($id);
            if ($eliminar) {
                $_SESSION['flash_success'] = "Producto eliminado correctamente";
                header('Location: ' . BASE_URL . '/admin/productos');
            } else {
                $_SESSION['flash_error'] = "Error al eliminar el producto";
                header('Location: ' . BASE_URL . '/admin/productos');
            }
        }
    }
}
