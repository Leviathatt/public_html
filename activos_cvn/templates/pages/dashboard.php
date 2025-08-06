<header class="main-header">
    <div>
        <h1>Dashboard</h1>
        <p>Resumen general de los activos de la empresa.</p>
    </div>
    <a href="#" class="btn btn-primary">
        <i class="fas fa-plus"></i> Registrar Nuevo Activo
    </a>
</header>

<div class="widget widget-grid">
    <div class="stat-card">
        <h5>Total de Activos</h5>
        <h2><?php echo htmlspecialchars($estadisticas['total_activos'] ?? 0); ?></h2>
    </div>
    <div class="stat-card">
        <h5>Asignados</h5>
        <h2><?php echo htmlspecialchars($estadisticas['total_asignados'] ?? 0); ?></h2>
    </div>
    <div class="stat-card">
        <h5>En Almacén</h5>
        <h2><?php echo htmlspecialchars($estadisticas['total_almacen'] ?? 0); ?></h2>
    </div>
    <div class="stat-card">
        <h5>Mantenimiento</h5>
        <h2>0</h2>
    </div>
</div>
    
<div class="widget">
    <h3>Activos Recientes</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr><th>ID</th><th>Nombre</th><th>Estado</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="3" style="text-align: center; padding: 2rem; color: var(--secondary-color);">No hay activos registrados todavía.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>