<div class="modal fade" id="modalProducto" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="tituloModal">Registrar Nuevo Producto</h4>
            </div>
            <div class="modal-body">
                <form id="formularioProducto">
                    <input type="hidden" id="action" name="action" value="crear">
                    
                    <div class="form-group">
                        <label>Código de Producto (ID)</label>
                        <div class="form-line"><input type="text" id="id_producto" name="id_producto" class="form-control" placeholder="Ej: NM400" required></div>
                    </div>
                    <div class="form-group">
                        <label>Nombre del Producto Base</label>
                        <select id="nombre" name="nombre" class="form-control" required>
                            </select>
                    </div>
                    <div class="form-group">
                        <label>Contenido Neto</label>
                        <select id="cont_neto" name="cont_neto" class="form-control" required>
                            </select>
                    </div>
                    <div class="form-group">
                        <label>Precio</label>
                        <div class="form-line"><input type="number" step="any" id="precio" name="precio" class="form-control" required></div>
                    </div>
                    <div class="form-group">
                        <label>Stock Inicial</label>
                        <div class="form-line"><input type="number" id="stock" name="stock" class="form-control" value="0" required></div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary waves-effect">Guardar</button>
                        <button type="button" class="btn btn-link waves-effect" data-dismiss="modal">Cerrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalNombre" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header"><h4 class="modal-title">Añadir Nombre de Producto</h4></div>
            <div class="modal-body">
                <form id="formAuxNombre">
                    <input type="hidden" name="action" value="crearNombre">
                    <div class="form-group">
                        <label>Código ID (Ej: DUR001)</label>
                        <div class="form-line"><input type="text" name="id_nombre" class="form-control" required maxlength="10"></div>
                    </div>
                    <div class="form-group">
                        <label>Nombre del Producto (Ej: Néctar de Durazno)</label>
                        <div class="form-line"><input type="text" name="txt_nombre" class="form-control" required></div>
                    </div>
                    <button type="submit" class="btn btn-block btn-success waves-effect">Registrar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPresentacion" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header"><h4 class="modal-title">Añadir Presentación</h4></div>
            <div class="modal-body">
                <form id="formAuxPresentacion">
                    <input type="hidden" name="action" value="crearPresentacion">
                    <div class="form-group">
                        <label>Contenido ID Numérico (Ej: 200)</label>
                        <div class="form-line"><input type="number" name="id_presentacion" class="form-control" required></div>
                    </div>
                    <div class="form-group">
                        <label>Descripción Visible (Ej: 200cc)</label>
                        <div class="form-line"><input type="text" name="txt_contenido" class="form-control" required></div>
                    </div>
                    <button type="submit" class="btn btn-block btn-success waves-effect">Registrar</button>
                </form>
            </div>
        </div>
    </div>
</div>
