    </main>
</div>
<nav class="mobile-bottom-nav">
    <a href="index.php?page=dashboard" class="<?php echo ($_GET['page'] ?? 'dashboard') == 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
    <a href="index.php?page=activos" class="<?php echo ($_GET['page'] ?? '') == 'activos' ? 'active' : ''; ?>"><i class="fas fa-box"></i><span>Activos</span></a>
    <a href="index.php?page=activo_crear"><i class="fas fa-plus-circle fa-lg"></i><span>Añadir</span></a>
    <a href="#"><i class="fas fa-users"></i><span>Usuarios</span></a>
    <a href="index.php?page=logout"><i class="fas fa-sign-out-alt"></i><span>Salir</span></a>
</nav>

<div class="modal fade" id="firmaModal" tabindex="-1" aria-labelledby="firmaModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="firmaModalLabel">Asignar Activo</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
            <label for="supervisorSelect">Asignar a Supervisor:</label>
            <select class="form-control" id="supervisorSelect" required>
                <option value="">-- Seleccione un supervisor --</option>
                <?php if (isset($supervisores) && is_array($supervisores)): ?>
                    <?php foreach ($supervisores as $supervisor): ?>
                        <option value="<?php echo $supervisor['id']; ?>"><?php echo htmlspecialchars($supervisor['nombre']); ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
        <label>Firma de quien recibe:</label>
        <div style="border: 1px dashed #ccc; border-radius: 5px; height: 200px; width: 100%;">
            <canvas id="signature-pad" class="signature-pad"></canvas>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-action="clear">Limpiar</button>
        <button type="button" class="btn btn-primary" data-action="save">Completar Asignación</button>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script src="js/app.js"></script>
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => navigator.serviceWorker.register('service-worker.js'));
    }
</script>
</body>
</html>