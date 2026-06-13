$(document).ready(function () {
    cargarProductos();
    cargarNombres();
    cargarPresentaciones();
    cargarSelects();

    $('#formularioProducto').on('submit', function (e) {
        e.preventDefault();
        guardarProducto();
    });

    $('#formAuxNombre').on('submit', function (e) {
        e.preventDefault();
        guardarNombre();
    });

    $('#formAuxPresentacion').on('submit', function (e) {
        e.preventDefault();
        guardarPresentacion();
    });
});

function cargarProductos() {
    $.post('app/controllers/ProductoController.php', { action: 'listar' }, function (res) {
        if (!res.success) {
            $('#tablaProductos tbody').html('<tr><td colspan="6" class="text-center">No se pudieron cargar los productos</td></tr>');
            return;
        }

        let html = '';
        (res.data || []).forEach(function (p) {
            html += '<tr>' +
                '<td>' + (p.id || '') + '</td>' +
                '<td>' + (p.nombre_real || p.nombre_id || '') + '</td>' +
                '<td>' + (p.presentacion_real || p.cont_neto_id || '') + '</td>' +
                '<td>' + (p.precio || '0.00') + '</td>' +
                '<td>' + (p.stock || 0) + '</td>' +
                '<td>' +
                '<button class="btn btn-xs btn-warning" onclick="editarProducto(\'' + p.id + '\')"><i class="material-icons">edit</i></button> ' +
                '<button class="btn btn-xs btn-danger" onclick="eliminarProducto(\'' + p.id + '\')"><i class="material-icons">delete</i></button>' +
                '</td>' +
                '</tr>';
        });
        $('#tablaProductos tbody').html(html || '<tr><td colspan="6" class="text-center">No hay productos registrados</td></tr>');
    }, 'json');
}

function cargarNombres() {
    $.post('app/controllers/ProductoController.php', { action: 'listarNombresSelect' }, function (res) {
        let html = '';
        (res.data || []).forEach(function (item) {
            html += '<tr>' +
                '<td>' + (item.id || '') + '</td>' +
                '<td>' + (item.nombre || '') + '</td>' +
                '<td><button class="btn btn-xs btn-danger" onclick="eliminarNombre(\'' + item.id + '\')"><i class="material-icons">delete</i></button></td>' +
                '</tr>';
        });
        $('#tablaNombres tbody').html(html || '<tr><td colspan="3" class="text-center">No hay nombres registrados</td></tr>');
    }, 'json');
}

function cargarPresentaciones() {
    $.post('app/controllers/ProductoController.php', { action: 'listarPresentacionesSelect' }, function (res) {
        let html = '';
        (res.data || []).forEach(function (item) {
            html += '<tr>' +
                '<td>' + (item.id || '') + '</td>' +
                '<td>' + (item.contenido || '') + '</td>' +
                '<td><button class="btn btn-xs btn-danger" onclick="eliminarPresentacion(\'' + item.id + '\')"><i class="material-icons">delete</i></button></td>' +
                '</tr>';
        });
        $('#tablaPresentaciones tbody').html(html || '<tr><td colspan="3" class="text-center">No hay presentaciones registradas</td></tr>');
    }, 'json');
}

function cargarSelects() {
    $.post('app/controllers/ProductoController.php', { action: 'listarNombresSelect' }, function (res) {
        let html = '<option value="">Seleccione...</option>';
        (res.data || []).forEach(function (item) {
            html += '<option value="' + item.id + '">' + item.nombre + '</option>';
        });
        $('#nombre').html(html);
    }, 'json');

    $.post('app/controllers/ProductoController.php', { action: 'listarPresentacionesSelect' }, function (res) {
        let html = '<option value="">Seleccione...</option>';
        (res.data || []).forEach(function (item) {
            html += '<option value="' + item.id + '">' + item.contenido + '</option>';
        });
        $('#cont_neto').html(html);
    }, 'json');
}

function guardarProducto() {
    const datos = $('#formularioProducto').serialize();
    const action = $('#action').val();

    $.post('app/controllers/ProductoController.php', datos + '&action=' + action, function (res) {
        if (res.success) {
            $('#modalProducto').modal('hide');
            $('#formularioProducto')[0].reset();
            $('#action').val('crear');
            cargarProductos();
            cargarSelects();
            alert('Producto guardado correctamente');
        } else {
            alert(res.msj || res.message || 'No se pudo guardar el producto');
        }
    }, 'json');
}

function editarProducto(id) {
    $.post('app/controllers/ProductoController.php', { action: 'consultar', id: id }, function (res) {
        if (!res.success || !res.data.length) {
            alert('No se pudo cargar el producto');
            return;
        }

        const p = res.data[0];
        $('#tituloModal').text('Editar Producto');
        $('#action').val('editar');
        $('#id_producto').val(p.id).prop('readonly', true);
        $('#nombre').val(p.nombre);
        $('#cont_neto').val(p.cont_neto);
        $('#precio').val(p.precio);
        $('#stock').val(p.stock);
        $('#modalProducto').modal('show');
    }, 'json');
}

function eliminarProducto(id) {
    if (!confirm('¿Desea eliminar este producto?')) return;
    $.post('app/controllers/ProductoController.php', { action: 'eliminar', id: id }, function (res) {
        if (res.success) {
            cargarProductos();
            alert('Producto eliminado');
        } else {
            alert('No se pudo eliminar');
        }
    }, 'json');
}

function guardarNombre() {
    $.post('app/controllers/ProductoController.php', $('#formAuxNombre').serialize(), function (res) {
        if (res.success) {
            $('#modalNombre').modal('hide');
            $('#formAuxNombre')[0].reset();
            cargarNombres();
            cargarSelects();
            alert('Nombre agregado');
        } else {
            alert(res.msj || res.message || 'No se pudo guardar el nombre');
        }
    }, 'json');
}

function guardarPresentacion() {
    $.post('app/controllers/ProductoController.php', $('#formAuxPresentacion').serialize(), function (res) {
        if (res.success) {
            $('#modalPresentacion').modal('hide');
            $('#formAuxPresentacion')[0].reset();
            cargarPresentaciones();
            cargarSelects();
            alert('Presentación agregada');
        } else {
            alert(res.msj || res.message || 'No se pudo guardar la presentación');
        }
    }, 'json');
}

function eliminarNombre(id) {
    if (!confirm('¿Eliminar este nombre de producto?')) return;
    $.post('app/controllers/ProductoController.php', { action: 'eliminarNombre', id: id }, function (res) {
        if (res.success) {
            cargarNombres();
            cargarSelects();
            alert('Nombre eliminado');
        } else {
            alert('No se pudo eliminar');
        }
    }, 'json');
}

function eliminarPresentacion(id) {
    if (!confirm('¿Eliminar esta presentación?')) return;
    $.post('app/controllers/ProductoController.php', { action: 'eliminarPresentacion', id: id }, function (res) {
        if (res.success) {
            cargarPresentaciones();
            cargarSelects();
            alert('Presentación eliminada');
        } else {
            alert('No se pudo eliminar');
        }
    }, 'json');
}
