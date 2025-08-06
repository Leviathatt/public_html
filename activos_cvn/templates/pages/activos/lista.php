<header class="main-header">
    <div>
        <h1>Gestión de Activos</h1>
        <p>Lista completa de activos de la empresa.</p>
    </div>
    <a href="index.php?page=activo_crear" class="btn btn-primary">
    <i class="fas fa-plus"></i> Registrar Nuevo Activo
</a>
    </a>
</header>

<div class="widget full-width">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Activo</th>
                    <th>Serial</th>
                    <th>Estado</th>
                    <th>Asignado a</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($activos as $activo): ?>
                    <tr>
                        <td><?php echo $activo['id']; ?></td>
                        <td><?php echo htmlspecialchars($activo['nombre_activo']); ?></td>
                        <td><?php echo htmlspecialchars($activo['serial']); ?></td>
                        <td><?php echo htmlspecialchars($activo['estado']); ?></td>
                        <td><?php echo htmlspecialchars($activo['nombre_usuario_actual'] ?? 'N/A'); ?></td>
                        <td>
                            <?php if ($activo['estado'] == 'En Almacén'): ?>
                                <button class="btn btn-sm btn-success action-assign"
                                        style="background-color:#198754; color:white; padding: 5px 10px; border:none; border-radius:5px; cursor:pointer;"
                                        data-toggle="modal"
                                        data-target="#firmaModal"
                                        data-asset-id="<?php echo $activo['id']; ?>"
                                        data-asset-name="<?php echo htmlspecialchars($activo['nombre_activo']); ?>">
                                    Asignar
                                </button>
                            <?php else: ?>
                                <button class="btn btn-sm" disabled style="padding: 5px 10px;">Asignado</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($activos)): ?>
                    <tr><td colspan="6" style="text-align:center;">No hay activos registrados.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>