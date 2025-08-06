<header class="main-header">
    <div>
        <h1>Registrar Nuevo Activo</h1>
        <p>Introduce la información del nuevo equipo o material.</p>
    </div>
    <a href="index.php?page=activos" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver a la lista
    </a>
</header>

<div class="widget full-width">
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form action="index.php?page=activo_procesar_creacion" method="POST">
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="nombre_activo">Nombre del Activo (*)</label>
                <input type="text" class="form-control" id="nombre_activo" name="nombre_activo" required>
            </div>
            <div class="form-group col-md-6">
                <label for="serial">Número de Serie</label>
                <input type="text" class="form-control" id="serial" name="serial">
            </div>
        </div>
        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="marca">Marca</label>
                <input type="text" class="form-control" id="marca" name="marca">
            </div>
            <div class="form-group col-md-6">
                <label for="modelo">Modelo</label>
                <input type="text" class="form-control" id="modelo" name="modelo">
            </div>
        </div>
        
        <hr>
        
        <div class="text-right">
            <button type="submit" class="btn btn-primary">Guardar Activo</button>
        </div>
    </form>
</div>