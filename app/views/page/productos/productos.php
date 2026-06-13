<section class="content">
    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header" style="background-color: #2196F3; padding-bottom: 0;">
                        <ul class="nav nav-tabs tab-nav-right" role="tablist" style="border-bottom: none;">
                            <li role="presentation" class="active">
                                <a href="#tab_productos" data-toggle="tab" style="color:white; font-weight:bold;">
                                    <i class="material-icons">store</i> PRODUCTOS
                                </a>
                            </li>
                            <li role="presentation">
                                <a href="#tab_nombres" data-toggle="tab" style="color:white; font-weight:bold;">
                                    <i class="material-icons">label</i> NOMBRES (CATÁLOGO)
                                </a>
                            </li>
                            <li role="presentation">
                                <a href="#tab_presentaciones" data-toggle="tab" style="color:white; font-weight:bold;">
                                    <i class="material-icons">straighten</i> PRESENTACIONES
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="body">
                        <div class="tab-content">
                            
                            <div role="tabpanel" class="tab-pane fade in active" id="tab_productos">
                                <div style="margin-bottom: 15px;">
                                    <button type="button" class="btn btn-success btn-circle waves-effect" data-toggle="modal" data-target="#modalProducto" id="abrirModal">
                                        <i class="material-icons">add</i>
                                    </button> <b style="margin-left:10px;">Nuevo Producto</b>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover" id="tablaProductos" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Código</th>
                                                <th>Nombre Producto</th>
                                                <th>Cont. Neto</th>
                                                <th>Precio</th>
                                                <th>Stock</th>
                                                <th>Opciones</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane fade" id="tab_nombres">
                                <div style="margin-bottom: 15px;">
                                    <button type="button" class="btn btn-primary btn-circle waves-effect" data-toggle="modal" data-target="#modalNombre">
                                        <i class="material-icons">add</i>
                                    </button> <b style="margin-left:10px;">Agregar Nuevo Nombre base</b>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover" id="tablaNombres" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>ID Interno (Código)</th>
                                                <th>Nombre Descriptivo</th>
                                                <th>Opción</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane fade" id="tab_presentaciones">
                                <div style="margin-bottom: 15px;">
                                    <button type="button" class="btn btn-info btn-circle waves-effect" data-toggle="modal" data-target="#modalPresentacion">
                                        <i class="material-icons">add</i>
                                    </button> <b style="margin-left:10px;">Agregar Nueva Presentación (cc)</b>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover" id="tablaPresentaciones" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>ID Contenido (Numérico)</th>
                                                <th>Descripción Textual</th>
                                                <th>Opción</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'app/views/page/productos/modal.php'; ?>
<script src="resources/library/plugins/jquery/jquery.min.js"></script>
<script src="public/js/productos.js"></script>