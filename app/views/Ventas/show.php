<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Detalle de Venta #<?= $venta['id_venta'] ?></h4>
        </div>
        <div class="card-body">
            <p><strong>Fecha:</strong> <?= date('d/m/Y H:i', strtotime($venta['fecha'])) ?></p>
            <p><strong>Usuario:</strong> <?= htmlspecialchars($venta['first_name'] . ' ' . $venta['last_name']) ?></p>
            <p><strong>Total:</strong> $<?= number_format($venta['total'], 2) ?></p>

            <h5 class="mt-4">Productos</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($venta['detalles'] as $det): ?>
                    <tr>
                        <td><?= htmlspecialchars($det['producto_nombre']) ?></td>
                        <td><?= $det['cantidad'] ?></td>
                        <td>$<?= number_format($det['precio_unitario'], 2) ?></td>
                        <td>$<?= number_format($det['subtotal'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <a href="<?= BASE_URL ?>/venta/index" class="btn btn-secondary">Volver al historial</a>
        </div>
    </div>
</div>