<?php
require_once __DIR__ . '/../models/PedidoModel.php';

class PedidoController {
    private $modelo;

    public function __construct() {
        $this->modelo = new PedidoModel();
    }

    public function ejecutar($accion, $datos = []) {
        switch ($accion) {
            case 'ordenes':
                return json_encode(['success' => true, 'data' => $this->modelo->listarOrdenes()]);

            case 'productos':
                return json_encode(['success' => true, 'data' => $this->modelo->listarProductos()]);

            case 'detalle':
                $idOrden = $datos['id_pedido'] ?? 0;
                return json_encode(['success' => true, 'data' => $this->modelo->listarDetalle($idOrden)]);

            case 'agregar':
                $ok = $this->modelo->agregarProducto($datos);
                return json_encode(['success' => $ok, 'message' => $ok ? 'Producto agregado correctamente' : 'No se pudo agregar el producto']);

            case 'eliminar':
                $idDetalle = $datos['id'] ?? 0;
                $idOrden = $datos['id_pedido'] ?? 0;
                $ok = $this->modelo->eliminarProducto($idDetalle, $idOrden);
                return json_encode(['success' => $ok, 'message' => $ok ? 'Producto eliminado correctamente' : 'No se pudo eliminar el producto']);

            default:
                return json_encode(['success' => false, 'message' => 'Accion no reconocida']);
        }
    }
}

if (isset($_POST['action'])) {
    $controller = new PedidoController();
    echo $controller->ejecutar($_POST['action'], $_POST);
}
?>
