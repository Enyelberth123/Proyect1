<?php
require_once __DIR__ . '/../../config/conex.php';

class PedidoModel extends Conexion {
    private function obtenerConexion() {
        return Conexion::conectar();
    }

    private function asegurarColumnasMonetarias($conexion) {
        $columnas = [
            ['tabla' => 'pedido', 'campo' => 'total', 'sql' => "ALTER TABLE pedido MODIFY total DECIMAL(18,6) NOT NULL DEFAULT 0"],
            ['tabla' => 'detalle_pedido', 'campo' => 'precio_unitario', 'sql' => "ALTER TABLE detalle_pedido MODIFY precio_unitario DECIMAL(18,6) NOT NULL DEFAULT 0"]
        ];

        foreach ($columnas as $columna) {
            $stmt = $conexion->prepare("SHOW COLUMNS FROM {$columna['tabla']} WHERE Field = ?");
            $stmt->execute([$columna['campo']]);
            $info = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($info && strtolower($info['Type']) !== 'decimal(18,6)') {
                $conexion->exec($columna['sql']);
            }
        }
    }

    private function siguienteId($conexion, $tabla) {
        try {
            $stmt = $conexion->query("SELECT COALESCE(MAX(id), 0) + 1 AS siguiente FROM $tabla");
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)($row['siguiente'] ?? 1);
        } catch (Exception $e) {
            return 1;
        }
    }

    private function recalcularTotalOrden($conexion, $idOrden) {
        $stmt = $conexion->prepare(
            "SELECT COALESCE(SUM(cantidad * precio_unitario), 0) AS total
             FROM detalle_pedido
             WHERE id_pedido = ?"
        );
        $stmt->execute([$idOrden]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $total = $row['total'] ?? 0;

        $update = $conexion->prepare("UPDATE pedido SET total = ? WHERE id = ?");
        $update->execute([$total, $idOrden]);
    }

    public function listarOrdenes() {
        try {
            $conexion = $this->obtenerConexion();
            if (!$conexion) {
                return [];
            }
            $this->asegurarColumnasMonetarias($conexion);

            $stmt = $conexion->prepare(
                "SELECT p.id, p.fecha, p.total,
                        COALESCE(c.nombre, '') AS cliente,
                        COALESCE(u.nombre, '') AS vendedor,
                        COALESCE(e.nombre, 'Pendiente') AS estatus,
                        COUNT(dp.id) AS productos
                 FROM pedido p
                 LEFT JOIN cliente c ON p.id_cliente = c.id
                 LEFT JOIN usuarios u ON p.id_vendedor = u.id
                 LEFT JOIN estatus e ON p.id_estatus = e.id
                 LEFT JOIN detalle_pedido dp ON dp.id_pedido = p.id
                 GROUP BY p.id, p.fecha, p.total, c.nombre, u.nombre, e.nombre
                 ORDER BY p.id DESC"
            );
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    public function listarProductos() {
        try {
            $conexion = $this->obtenerConexion();
            if (!$conexion) {
                return [];
            }
            $this->asegurarColumnasMonetarias($conexion);

            $stmt = $conexion->prepare(
                "SELECT p.id, COALESCE(np.nombre, p.nombre) AS nombre, p.precio, p.stock
                 FROM producto p
                 LEFT JOIN nombre_producto np ON p.nombre = np.id
                 ORDER BY nombre ASC"
            );
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    public function listarDetalle($idOrden) {
        try {
            $conexion = $this->obtenerConexion();
            if (!$conexion) {
                return [];
            }

            $stmt = $conexion->prepare(
                "SELECT dp.id, dp.id_pedido, dp.id_producto, dp.cantidad, dp.precio_unitario,
                        (dp.cantidad * dp.precio_unitario) AS subtotal,
                        COALESCE(np.nombre, pr.nombre, dp.id_producto) AS producto
                 FROM detalle_pedido dp
                 LEFT JOIN producto pr ON dp.id_producto = pr.id
                 LEFT JOIN nombre_producto np ON pr.nombre = np.id
                 WHERE dp.id_pedido = ?
                 ORDER BY dp.id ASC"
            );
            $stmt->execute([$idOrden]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    public function agregarProducto($data) {
        try {
            $conexion = $this->obtenerConexion();
            if (!$conexion) {
                return false;
            }
            $this->asegurarColumnasMonetarias($conexion);

            $idOrden = $data['id_pedido'] ?? 0;
            $idProducto = $data['id_producto'] ?? '';
            $cantidad = (int)($data['cantidad'] ?? 0);

            if (empty($idOrden) || empty($idProducto) || $cantidad <= 0) {
                return false;
            }

            $producto = $conexion->prepare("SELECT id, precio FROM producto WHERE id = ? LIMIT 1");
            $producto->execute([$idProducto]);
            $row = $producto->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                return false;
            }

            $precio = $row['precio'];

            $conexion->beginTransaction();

            $existente = $conexion->prepare(
                "SELECT id, cantidad FROM detalle_pedido WHERE id_pedido = ? AND id_producto = ? LIMIT 1"
            );
            $existente->execute([$idOrden, $idProducto]);
            $detalle = $existente->fetch(PDO::FETCH_ASSOC);

            if ($detalle) {
                $stmt = $conexion->prepare(
                    "UPDATE detalle_pedido SET cantidad = ?, precio_unitario = ? WHERE id = ?"
                );
                $stmt->execute([
                    ((int)$detalle['cantidad']) + $cantidad,
                    $precio,
                    $detalle['id']
                ]);
            } else {
                $idDetalle = $this->siguienteId($conexion, 'detalle_pedido');
                $stmt = $conexion->prepare(
                    "INSERT INTO detalle_pedido (id, id_pedido, id_producto, cantidad, precio_unitario)
                     VALUES (?, ?, ?, ?, ?)"
                );
                $stmt->execute([$idDetalle, $idOrden, $idProducto, $cantidad, $precio]);
            }

            $this->recalcularTotalOrden($conexion, $idOrden);
            $conexion->commit();
            return true;
        } catch (Exception $e) {
            if (isset($conexion) && $conexion && $conexion->inTransaction()) {
                $conexion->rollBack();
            }
            return false;
        }
    }

    public function eliminarProducto($idDetalle, $idOrden) {
        try {
            $conexion = $this->obtenerConexion();
            if (!$conexion) {
                return false;
            }
            $this->asegurarColumnasMonetarias($conexion);

            $conexion->beginTransaction();
            $stmt = $conexion->prepare("DELETE FROM detalle_pedido WHERE id = ?");
            $ok = $stmt->execute([$idDetalle]);
            $this->recalcularTotalOrden($conexion, $idOrden);
            $conexion->commit();
            return $ok;
        } catch (Exception $e) {
            if (isset($conexion) && $conexion && $conexion->inTransaction()) {
                $conexion->rollBack();
            }
            return false;
        }
    }
}
?>
