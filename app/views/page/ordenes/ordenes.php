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
</style>
<section class="content">
    <div class="container-fluid">
        <div class="bloque-encabezado">
            <h2>Gestion de Ordenes</h2>
        </div>

        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <button class="btn btn-primary" onclick="abrirModalCrear()">
                            <i class="material-icons">add</i> Nueva Orden
                        </button>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Cliente</th>
                                    <th>Vendedor</th>
                                    <th>Fecha</th>
                                    <th>Total</th>
                                    <th>Estatus</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tablaOrdenes">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalOrden" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="tituloModal">Formulario de Orden</h4>
            </div>
            <div class="modal-body">
                <form id="formOrden">
                    <input type="hidden" id="orden_id" name="id">

                    <label for="id_cliente">Cliente</label>
                    <div class="form-group">
                        <div class="form-line">
                            <select class="form-control show-tick" name="id_cliente" id="id_cliente" required>
                                <option value="">Seleccione un cliente</option>
                            </select>
                        </div>
                    </div>

                    <label for="id_vendedor">Vendedor</label>
                    <div class="form-group">
                        <div class="form-line">
                            <select class="form-control show-tick" name="id_vendedor" id="id_vendedor" required>
                                <option value="">Seleccione un vendedor</option>
                            </select>
                        </div>
                    </div>

                    <label for="fecha">Fecha</label>
                    <div class="form-group">
                        <div class="form-line">
                            <input type="date" class="form-control" name="fecha" id="fecha" required>
                        </div>
                    </div>

                    <div id="grupo_estatus_orden" style="display:none;">
                        <label for="id_estatus">Estatus</label>
                        <div class="form-group">
                            <select class="form-control show-tick" name="id_estatus" id="id_estatus">
                                <option value="">Seleccione estatus</option>
                            </select>
                        </div>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success waves-effect" onclick="guardarOrden()">GUARDAR</button>
                <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">CANCELAR</button>
            </div>
        </div>
    </div>
</div>

<script>
let accionActual = 'crear';

$(document).ready(function() {
    cargarCombos();
    listarOrdenes();
});

function money(valor) {
    if (valor === null || valor === undefined || valor === '') {
        return '$0';
    }

    return '$' + String(valor).replace(/(\.\d*?)0+$/, '$1').replace(/\.$/, '');
}

function cargarCombos() {
    $.post('app/controllers/OrdenController.php', { action: 'clientes' }, function(resp) {
        if (resp && resp.success) {
            let html = '<option value="">Seleccione un cliente</option>';
            resp.data.forEach(function(c) {
                html += '<option value="' + c.id + '">' + c.nombre + ' ' + c.apellido + '</option>';
            });
            $('#id_cliente').html(html);
        }
    }, 'json');

    $.post('app/controllers/OrdenController.php', { action: 'vendedores' }, function(resp) {
        if (resp && resp.success) {
            let html = '<option value="">Seleccione un vendedor</option>';
            resp.data.forEach(function(v) {
                html += '<option value="' + v.id + '">' + v.nombre + ' ' + v.apellido + '</option>';
            });
            $('#id_vendedor').html(html);
        }
    }, 'json');

    $.post('app/controllers/OrdenController.php', { action: 'estatus' }, function(resp) {
        if (resp && resp.success) {
            let html = '<option value="">Seleccione estatus</option>';
            resp.data.forEach(function(e) {
                html += '<option value="' + e.id + '">' + e.nombre + '</option>';
            });
            $('#id_estatus').html(html);
        }
    }, 'json');
}

function listarOrdenes() {
    $.post('app/controllers/OrdenController.php', { action: 'listar' }, function(resp) {
        if (!resp || !resp.success) {
            $('#tablaOrdenes').html('<tr><td colspan="7" style="text-align:center; color:#999">No se pudieron cargar las ordenes</td></tr>');
            return;
        }

        if (!resp.data || resp.data.length === 0) {
            $('#tablaOrdenes').html('<tr><td colspan="7" style="text-align:center; color:#999">No hay ordenes cargadas aun</td></tr>');
            return;
        }

        let html = '';
        resp.data.forEach(function(p) {
            html += '<tr>' +
                '<td>' + p.id + '</td>' +
                '<td>' + (p.cliente || '-') + '</td>' +
                '<td>' + (p.vendedor || '-') + '</td>' +
                '<td>' + p.fecha + '</td>' +
                '<td>' + money(p.total) + '</td>' +
                '<td>' + (p.estatus || '-') + '</td>' +
                '<td>' +
                    '<button class="btn btn-xs btn-warning" title="Editar" onclick="abrirModalEditar(' + p.id + ')"><i class="material-icons">edit</i></button> ' +
                    '<button class="btn btn-xs btn-danger" title="Eliminar" onclick="eliminarOrden(' + p.id + ')"><i class="material-icons">delete</i></button>' +
                '</td>' +
                '</tr>';
        });
        $('#tablaOrdenes').html(html);
    }, 'json');
}

function abrirModalCrear() {
    accionActual = 'crear';
    $('#tituloModal').text('Registrar Nueva Orden');
    $('#formOrden')[0].reset();
    $('#orden_id').val('');
    $('#id_estatus').val('');
    $('#grupo_estatus_orden').hide();
    $('#modalOrden').modal('show');
}

function abrirModalEditar(id) {
    accionActual = 'editar';
    $('#tituloModal').text('Editar Orden');
    $('#orden_id').val(id);

    $.post('app/controllers/OrdenController.php', { action: 'listar' }, function(resp) {
        if (resp && resp.success && resp.data) {
            let orden = resp.data.find(function(item) { return item.id == id; });
            if (orden) {
                $('#id_cliente').val(orden.id_cliente || '');
                $('#id_vendedor').val(orden.id_vendedor || '');
                $('#fecha').val(orden.fecha || '');
                $('#id_estatus').val(orden.id_estatus || '');
                $('#grupo_estatus_orden').show();
                $('#modalOrden').modal('show');
            }
        }
    }, 'json');
}

function eliminarOrden(id) {
    if (!confirm('Desea eliminar esta orden?')) {
        return;
    }

    $.post('app/controllers/OrdenController.php', { action: 'eliminar', id: id }, function(res) {
        if (res && res.success) {
            listarOrdenes();
            alert(res.message || 'Orden eliminada correctamente');
        } else {
            alert(res && res.message ? res.message : 'No se pudo eliminar la orden');
        }
    }, 'json');
}

function guardarOrden() {
    const datos = $('#formOrden').serialize() + '&action=' + accionActual;

    $.post('app/controllers/OrdenController.php', datos, function(res) {
        if (res && res.success) {
            $('#modalOrden').modal('hide');
            $('#formOrden')[0].reset();
            listarOrdenes();
            alert(res.message || 'Orden guardada correctamente');
        } else {
            alert(res && res.message ? res.message : 'No se pudo guardar la orden');
        }
    }, 'json');
}
</script>
