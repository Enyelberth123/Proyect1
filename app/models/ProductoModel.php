<?php
    require_once __DIR__ . '/../../config/conex.php';

    class ProductoModel extends Conexion {
        private $id;
        private $nombre;
        private $cont_neto;
        private $precio;
        private $stock;

        private $aux_id;
        private $aux_nombre;
        private $aux_contenido;

        public function setId($id){ $this->id = $id; }
        public function getId(){ return $this->id; }
        public function setNombre($nombre){ $this->nombre = $nombre; }
        public function getNombre(){ return $this->nombre; }
        public function setContNeto($cont_neto){ $this->cont_neto = $cont_neto; }
        public function getContNeto(){ return $this->cont_neto; }
        public function setPrecio($precio){ $this->precio = $precio; }
        public function getPrecio(){ return $this->precio; }
        public function setStock($stock){ $this->stock = $stock; }
        public function getStock(){ return $this->stock; }

        public function setAuxId($aux_id){ $this->aux_id = $aux_id; }
        public function setAuxNombre($aux_nombre){ $this->aux_nombre = $aux_nombre; }
        public function setAuxContenido($aux_contenido){ $this->aux_contenido = $aux_contenido; }

        private function ensureSchema() {
            $pdo = parent::conectar();
            if (!$pdo) {
                throw new Exception('No se pudo conectar a la base de datos.');
            }

            $pdo->exec("CREATE TABLE IF NOT EXISTS nombre_producto (id VARCHAR(20) PRIMARY KEY, nombre VARCHAR(100) NOT NULL)");
            $pdo->exec("CREATE TABLE IF NOT EXISTS presentacion (id INT PRIMARY KEY, contenido VARCHAR(50) NOT NULL)");
            $pdo->exec("CREATE TABLE IF NOT EXISTS producto (
                id VARCHAR(20) PRIMARY KEY,
                nombre VARCHAR(20) NOT NULL,
                `cont-neto` INT NOT NULL,
                precio DECIMAL(18,6) NOT NULL DEFAULT 0,
                stock INT NOT NULL DEFAULT 0,
                CONSTRAINT fk_producto_nombre FOREIGN KEY (nombre) REFERENCES nombre_producto(id),
                CONSTRAINT fk_producto_presentacion FOREIGN KEY (`cont-neto`) REFERENCES presentacion(id)
            )");
            $stmt = $pdo->query("SHOW COLUMNS FROM producto WHERE Field = 'precio'");
            $info = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($info && strtolower($info['Type']) !== 'decimal(18,6)') {
                $pdo->exec("ALTER TABLE producto MODIFY precio DECIMAL(18,6) NOT NULL DEFAULT 0");
            }
        }

        public function listar(){
            try {
                $this->ensureSchema();
                $sql = "SELECT p.id, p.nombre AS nombre_id, np.nombre AS nombre_real, p.`cont-neto` AS cont_neto_id, pr.contenido AS presentacion_real, p.precio, p.stock
                        FROM producto p
                        INNER JOIN nombre_producto np ON p.nombre = np.id
                        INNER JOIN presentacion pr ON p.`cont-neto` = pr.id";
                $stmt = parent::conectar()->prepare($sql);
                $stmt->execute();
                return array('success' => true, 'datos' => $stmt->fetchAll(PDO::FETCH_ASSOC));
            } catch (Exception $e) {
                return array('success' => false, 'error' => $e->getMessage());
            }
        }

        public function consultar(){
            try {
                $this->ensureSchema();
                $sql = "SELECT id, nombre, `cont-neto` AS cont_neto, precio, stock FROM producto WHERE id = :id";
                $stmt = parent::conectar()->prepare($sql);
                $stmt->bindparam(":id", $this->id, PDO::PARAM_STR);
                $stmt->execute();
                return array('success' => true, 'datos' => $stmt->fetchAll(PDO::FETCH_ASSOC));
            } catch (Exception $e) {
                return array('success' => false, 'error' => $e->getMessage());
            }
        }

        public function crear(){
            try {
                $this->ensureSchema();
                $sql = "INSERT INTO producto (id, nombre, `cont-neto`, precio, stock) VALUES (:id, :nombre, :cont_neto, :precio, :stock)";
                $stmt = parent::conectar()->prepare($sql);
                $stmt->bindparam(":id", $this->id, PDO::PARAM_STR);
                $stmt->bindparam(":nombre", $this->nombre, PDO::PARAM_STR);
                $stmt->bindparam(":cont_neto", $this->cont_neto, PDO::PARAM_INT);
                $stmt->bindparam(":precio", $this->precio, PDO::PARAM_STR);
                $stmt->bindparam(":stock", $this->stock, PDO::PARAM_INT);
                $stmt->execute();
                return array('success' => true);
            } catch (Exception $e) {
                return array('success' => false, 'msj' => $e->getMessage());
            }
        }

        public function editar(){
            try {
                $this->ensureSchema();
                $sql = "UPDATE producto SET nombre = :nombre, `cont-neto` = :cont_neto, precio = :precio, stock = :stock WHERE id = :id";
                $stmt = parent::conectar()->prepare($sql);
                $stmt->bindparam(":nombre", $this->nombre, PDO::PARAM_STR);
                $stmt->bindparam(":cont_neto", $this->cont_neto, PDO::PARAM_INT);
                $stmt->bindparam(":precio", $this->precio, PDO::PARAM_STR);
                $stmt->bindparam(":stock", $this->stock, PDO::PARAM_INT);
                $stmt->bindparam(":id", $this->id, PDO::PARAM_STR);
                $stmt->execute();
                return array('success' => true);
            } catch (Exception $e) {
                return array('success' => false, 'msj' => $e->getMessage());
            }
        }

        public function eliminar(){
            try {
                $this->ensureSchema();
                $sql = "DELETE FROM producto WHERE id = :id";
                $stmt = parent::conectar()->prepare($sql);
                $stmt->bindparam(":id", $this->id, PDO::PARAM_STR);
                $stmt->execute();
                return array('success' => true);
            } catch (Exception $e) {
                return array('success' => false);
            }
        }

        public function listarNombres(){
            try {
                $this->ensureSchema();
                $sql = "SELECT id, nombre FROM nombre_producto";
                $stmt = parent::conectar()->prepare($sql);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                return array();
            }
        }

        public function crearNombre(){
            try {
                $this->ensureSchema();
                $sql = "INSERT INTO nombre_producto (id, nombre) VALUES (:id, :nombre)";
                $stmt = parent::conectar()->prepare($sql);
                $stmt->bindparam(":id", $this->aux_id, PDO::PARAM_STR);
                $stmt->bindparam(":nombre", $this->aux_nombre, PDO::PARAM_STR);
                $stmt->execute();
                return array('success' => true);
            } catch (Exception $e) { return array('success' => false, 'msj' => $e->getMessage()); }
        }

        public function eliminarNombre(){
            try {
                $this->ensureSchema();
                $sql = "DELETE FROM nombre_producto WHERE id = :id";
                $stmt = parent::conectar()->prepare($sql);
                $stmt->bindparam(":id", $this->aux_id, PDO::PARAM_STR);
                $stmt->execute();
                return array('success' => true);
            } catch (Exception $e) { return array('success' => false); }
        }

        public function listarPresentaciones(){
            try {
                $this->ensureSchema();
                $sql = "SELECT id, contenido FROM presentacion";
                $stmt = parent::conectar()->prepare($sql);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                return array();
            }
        }

        public function crearPresentacion(){
            try {
                $this->ensureSchema();
                $sql = "INSERT INTO presentacion (id, contenido) VALUES (:id, :contenido)";
                $stmt = parent::conectar()->prepare($sql);
                $stmt->bindparam(":id", $this->aux_id, PDO::PARAM_INT);
                $stmt->bindparam(":contenido", $this->aux_contenido, PDO::PARAM_STR);
                $stmt->execute();
                return array('success' => true);
            } catch (Exception $e) { return array('success' => false, 'msj' => $e->getMessage()); }
        }

        public function eliminarPresentacion(){
            try {
                $this->ensureSchema();
                $sql = "DELETE FROM presentacion WHERE id = :id";
                $stmt = parent::conectar()->prepare($sql);
                $stmt->bindparam(":id", $this->aux_id, PDO::PARAM_INT);
                $stmt->execute();
                return array('success' => true);
            } catch (Exception $e) { return array('success' => false); }
        }
    }
?>
