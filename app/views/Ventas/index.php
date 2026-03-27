<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><i class="fas fa-chart-line"></i> Historial de Ventas</h1>
        <a href="<?= BASE_URL ?>/venta/create" class="btn btn-primary"><i class="fas fa-cash-register"></i> Nueva Venta</a>
    </div>

    <?php if(empty($ventas)): ?>
        <div class="alert alert-info">No hay ventas registradas.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID Venta</th>
                        <th>Fecha</th>
                        <th>Usuario</th>
                        <th>Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($ventas as $v): ?>
                    <tr>
                        <td><?= $v['id_venta'] ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($v['fecha'])) ?></td>
                        <td><?= htmlspecialchars($v['first_name'] . ' ' . $v['last_name']) ?></td>
                        <td>$<?= number_format($v['total'], 2) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/venta/show/<?= $v['id_venta'] ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> Ver</a>
                            <a href="<?= BASE_URL ?>/venta/delete/<?= $v['id_venta'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta venta?')"><i class="fas fa-trash"></i> Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>