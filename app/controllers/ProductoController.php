<?php
    require_once __DIR__ . '/../core/BaseController.php';
    require_once __DIR__ . '/../models/ProductoModel.php';

    class ProductoController extends BaseController {

        public function ejecutar($action, $data) {
            $method = lcfirst($action);
            if (method_exists($this, $method)) {
                return $this->$method($data);
            }
            return $this->jsonResponse(['success' => false, 'message' => 'Acción no reconocida'], 404);
        }

        protected function listar($data) {
            $productos = new ProductoModel();
            $prod = $productos->listar();
            return $prod['success']
                ? $this->jsonResponse(['success' => true, 'data' => $prod['datos']])
                : $this->jsonResponse(['success' => false, 'msj' => 'Error']);
        }

        protected function crear($data) {
            $productos = new ProductoModel();
            $productos->setId($data["id_producto"] ?? '');
            $productos->setNombre($data["nombre"] ?? '');
            $productos->setContNeto($data["cont_neto"] ?? 0);
            $productos->setPrecio($data["precio"] ?? 0);
            $productos->setStock($data["stock"] ?? 0);
            return $this->jsonResponse($productos->crear());
        }

        protected function consultar($data) {
            $productos = new ProductoModel();
            $productos->setId($data["id"] ?? '');
            $resultado = $productos->consultar();
            return $resultado['success']
                ? $this->jsonResponse(['success' => true, 'data' => $resultado['datos']])
                : $this->jsonResponse(['success' => false, 'msj' => $resultado['error'] ?? 'Error']);
        }

        protected function editar($data) {
            $productos = new ProductoModel();
            $productos->setId($data["id_producto"] ?? '');
            $productos->setNombre($data["nombre"] ?? '');
            $productos->setContNeto($data["cont_neto"] ?? 0);
            $productos->setPrecio($data["precio"] ?? 0);
            $productos->setStock($data["stock"] ?? 0);
            return $this->jsonResponse($productos->editar());
        }

        protected function eliminar($data) {
            $productos = new ProductoModel();
            $productos->setId($data["id"] ?? '');
            return $this->jsonResponse($productos->eliminar());
        }

        protected function listarNombresSelect($data) {
            $productos = new ProductoModel();
            return $this->jsonResponse(['success' => true, 'data' => $productos->listarNombres()]);
        }

        protected function crearNombre($data) {
            $productos = new ProductoModel();
            $productos->setAuxId($data["id_nombre"] ?? '');
            $productos->setAuxNombre($data["txt_nombre"] ?? '');
            return $this->jsonResponse($productos->crearNombre());
        }

        protected function eliminarNombre($data) {
            $productos = new ProductoModel();
            $productos->setAuxId($data["id"] ?? '');
            return $this->jsonResponse($productos->eliminarNombre());
        }

        protected function listarPresentacionesSelect($data) {
            $productos = new ProductoModel();
            return $this->jsonResponse(['success' => true, 'data' => $productos->listarPresentaciones()]);
        }

        protected function crearPresentacion($data) {
            $productos = new ProductoModel();
            $productos->setAuxId($data["id_presentacion"] ?? 0);
            $productos->setAuxContenido($data["txt_contenido"] ?? '');
            return $this->jsonResponse($productos->crearPresentacion());
        }

        protected function eliminarPresentacion($data) {
            $productos = new ProductoModel();
            $productos->setAuxId($data["id"] ?? 0);
            return $this->jsonResponse($productos->eliminarPresentacion());
        }
    }

    if (isset($_POST['action'])) {
        $controller = new ProductoController();
        $controller->ejecutar($_POST['action'], $_POST);
    }
?>
