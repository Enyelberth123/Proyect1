// Registrar pedido
function registrarPedido() {
    $.post('index.php?controller=pedidos&action=registrar', {
        pedido: {
            id_vendedor: $('#vendedor').val(),
            id_cliente:  $('#cliente').val(),
            total:       calcularTotal()
        },
        detalles: obtenerFilasDetalle()
    }, function(res) {
        if (res.error) { alert(res.error); return; }
        window.location = 'index.php?controller=pedidos';
    }, 'json');
}

// Eliminar pedido
function eliminarPedido(id) {
    if (!confirm('¿Eliminar pedido #' + id + '?')) return;
    $.post('index.php?controller=pedidos&action=eliminar',
        { id: id },
        function(res) { $('#fila-' + id).remove(); },
    'json');
}

// Cambiar status de entrega
function cambiarStatus(id_pedido, id_estatus) {
    $.post('index.php?controller=pedidos&action=cambiarStatus', {
        id_pedido:  id_pedido,
        id_estatus: id_estatus
    }, function(res) {
        $('#badge-status-' + id_pedido)
            .text($('#sel-status-' + id_pedido + ' option:selected').text());
    }, 'json');
}

// Calcular total desde las filas de detalle
function calcularTotal() {
    let total = 0;
    $('.fila-detalle').each(function() {
        total += $(this).find('.cantidad').val() 
               * $(this).find('.precio').val();
    });
    return total;
}