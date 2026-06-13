<link rel="stylesheet" href="public/css/home.css">
<style>
    .content .container-fluid {
        padding-left: 10px;
        padding-right: 10px;
    }
    .bloque-encabezado {
        margin-bottom: 10px;
    }
    .card {
        margin-bottom: 15px;
    }
    .card .header {
        padding: 12px 15px;
    }
    .card .body {
        padding: 12px 15px;
    }
    .pedido-actions {
        white-space: nowrap;
    }
</style>
<section class="content">
    <div class="container-fluid">
        <div class="bloque-encabezado">
            <h2>Pedidos</h2>
        </div>

        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>Ordenes disponibles</h2>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th># Orden</th>
                                    <th>Cliente</th>
                                    <th>Vendedor</th>
                                    <th>Fecha</th>
                                    <th>Productos</th>
                                    <th>Total</th>
                                    <th>Estatus</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tablaOrdenesPedidos">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalProductosOrden" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="tituloModalPedido">Productos de la orden</h4>
            </div>
            <div class="modal-body">
                <form id="formProductoOrden">
                    <input type="hidden" id="id_pedido" name="id_pedido">
                    <div class="row clearfix">
                        <div class="col-sm-5">
                            <label for="id_producto">Producto</label>
                            <select class="form-control show-tick" name="id_producto" id="id_producto" required>
                                <option value="">Seleccione un producto</option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <label for="cantidad">Cantidad</label>
                            <input type="number" class="form-control" name="cantidad" id="cantidad" min="1" value="1" required>
                        </div>
                        <div class="col-sm-3">
                            <label for="precio_unitario">Precio unitario</label>
                            <input type="number" class="form-control" name="precio_unitario" id="precio_unitario" min="0" step="any" readonly>
                        </div>
                        <div class="col-sm-1">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-primary btn-block" onclick="agregarProducto()">
                                <i class="material-icons">add</i>
                            </button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio unitario</th>
                                <th>Subtotal</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tablaDetallePedido">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">CERRAR</button>
            </div>
        </div>
    </div>
</div>

<script>
let productosDisponibles = [];

$(document).ready(function() {
    cargarProductos();
    listarOrdenesPedidos();
});

function money(valor) {
    if (valor === null || valor === undefined || valor === '') {
        return '$0';
    }

    return '$' + String(valor).replace(/(\.\d*?)0+$/, '$1').replace(/\.$/, '');
}

function cargarProductos() {
    $.post('app/controllers/PedidoController.php', { action: 'productos' }, function(resp) {
        if (!resp || !resp.success) {
            return;
        }

        productosDisponibles = resp.data || [];
        let html = '<option value="">Seleccione un producto</option>';
        productosDisponibles.forEach(function(p) {
            html += '<option value="' + p.id + '" data-precio="' + p.precio + '">' + p.nombre + '</option>';
        });
        $('#id_producto').html(html);
    }, 'json');
}

function listarOrdenesPedidos() {
    $.post('app/controllers/PedidoController.php', { action: 'ordenes' }, function(resp) {
        if (!resp || !resp.success) {
            $('#tablaOrdenesPedidos').html('<tr><td colspan="8" style="text-align:center; color:#999">No se pudieron cargar las ordenes</td></tr>');
            return;
        }

        if (!resp.data || resp.data.length === 0) {
            $('#tablaOrdenesPedidos').html('<tr><td colspan="8" style="text-align:center; color:#999">No hay ordenes cargadas aun</td></tr>');
            return;
        }

        let html = '';
        resp.data.forEach(function(o) {
            html += '<tr>' +
                '<td>' + o.id + '</td>' +
                '<td>' + (o.cliente || '-') + '</td>' +
                '<td>' + (o.vendedor || '-') + '</td>' +
                '<td>' + (o.fecha || '-') + '</td>' +
                '<td>' + (o.productos || 0) + '</td>' +
                '<td>' + money(o.total) + '</td>' +
                '<td>' + (o.estatus || '-') + '</td>' +
                '<td class="pedido-actions">' +
                    '<button class="btn btn-xs btn-primary" title="Ingresar productos" onclick="abrirProductosOrden(' + o.id + ')"><i class="material-icons">playlist_add</i></button>' +
                '</td>' +
                '</tr>';
        });
        $('#tablaOrdenesPedidos').html(html);
    }, 'json');
}

function abrirProductosOrden(idOrden) {
    $('#id_pedido').val(idOrden);
    $('#tituloModalPedido').text('Productos de la orden #' + idOrden);
    $('#formProductoOrden')[0].reset();
    $('#cantidad').val(1);
    cargarDetalle(idOrden);
    $('#modalProductosOrden').modal('show');
}

function cargarDetalle(idOrden) {
    $.post('app/controllers/PedidoController.php', { action: 'detalle', id_pedido: idOrden }, function(resp) {
        if (!resp || !resp.success) {
            $('#tablaDetallePedido').html('<tr><td colspan="5" style="text-align:center; color:#999">No se pudo cargar el detalle</td></tr>');
            return;
        }

        if (!resp.data || resp.data.length === 0) {
            $('#tablaDetallePedido').html('<tr><td colspan="5" style="text-align:center; color:#999">Esta orden no tiene productos aun</td></tr>');
            return;
        }

        let html = '';
        resp.data.forEach(function(d) {
            html += '<tr>' +
                '<td>' + (d.producto || '-') + '</td>' +
                '<td>' + d.cantidad + '</td>' +
                '<td>' + money(d.precio_unitario) + '</td>' +
                '<td>' + money(d.subtotal) + '</td>' +
                '<td><button class="btn btn-xs btn-danger" title="Eliminar" onclick="eliminarProducto(' + d.id + ', ' + d.id_pedido + ')"><i class="material-icons">delete</i></button></td>' +
                '</tr>';
        });
        $('#tablaDetallePedido').html(html);
    }, 'json');
}

$('#id_producto').on('change', function() {
    const precio = $('#id_producto option:selected').data('precio') || 0;
    $('#precio_unitario').val(precio);
});

function agregarProducto() {
    const idOrden = $('#id_pedido').val();
    const datos = $('#formProductoOrden').serialize() + '&action=agregar';

    $.post('app/controllers/PedidoController.php', datos, function(res) {
        if (res && res.success) {
            $('#formProductoOrden')[0].reset();
            $('#cantidad').val(1);
            cargarDetalle(idOrden);
            listarOrdenesPedidos();
        } else {
            alert(res && res.message ? res.message : 'No se pudo agregar el producto');
        }
    }, 'json');
}

function eliminarProducto(idDetalle, idOrden) {
    if (!confirm('Desea eliminar este producto de la orden?')) {
        return;
    }

    $.post('app/controllers/PedidoController.php', {
        action: 'eliminar',
        id: idDetalle,
        id_pedido: idOrden
    }, function(res) {
        if (res && res.success) {
            cargarDetalle(idOrden);
            listarOrdenesPedidos();
        } else {
            alert(res && res.message ? res.message : 'No se pudo eliminar el producto');
        }
    }, 'json');
}
</script>
