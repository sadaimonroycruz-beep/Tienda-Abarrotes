<?php
$user = $_SESSION['user'] ?? [];
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h2 class="mb-4">Panel Principal Tienda Cruz</h2>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Ventas hoy</h6>
                    <h3 class="fw-bold">$<?= number_format($data['monto_hoy'], 2) ?></h3>
                    <small><?= $data['ventas_hoy'] ?> ventas</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Pedidos totales</h6>
                    <h3 class="fw-bold"><?= $data['total_pedidos'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Clientes</h6>
                    <h3 class="fw-bold"><?= $data['total_clientes'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Ingresos totales</h6>
                    <h3 class="fw-bold">$<?= number_format($data['ingresos_totales'], 2) ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-exclamation-triangle"></i> Productos con stock bajo (≤5)
                </div>
                <div class="card-body">
                    <?php if(count($data['productos_bajo']) > 0): ?>
                        <ul class="list-group">
                            <?php foreach($data['productos_bajo'] as $p): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?= htmlspecialchars($p['nombre']) ?>
                                <span class="badge bg-danger rounded-pill">Stock: <?= $p['stock'] ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-success"><i class="fas fa-check-circle"></i> Todos los productos con stock suficiente.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-chart-line"></i> Últimas ventas
                </div>
                <div class="card-body">
                    <?php
                    $ventaModel = new Venta();
                    $ultimas = array_slice($ventaModel->getAll(), 0, 5);
                    ?>
                    <?php if(!empty($ultimas)): ?>
                        <table class="table table-sm">
                            <thead>
                                发展<th>Fecha</th><th>Total</th><th>Usuario</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($ultimas as $v): ?>
                                <tr>
                                    <td><?= date('d/m/Y H:i', strtotime($v['fecha'])) ?></td>
                                    <td>$<?= number_format($v['total'], 2) ?></td>
                                    <td><?= htmlspecialchars($v['first_name'] . ' ' . $v['last_name']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p>No hay ventas registradas.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>