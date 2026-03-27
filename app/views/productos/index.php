<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><i class="fas fa-box"></i> Productos</h1>
        <a href="<?= BASE_URL ?>/producto/create" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo Producto</a>
    </div>

    <?php if(empty($productos)): ?>
        <div class="alert alert-info">No hay productos registrados.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Categoría</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($productos as $prod): ?>
                    <tr>
                        <td><?= $prod['id_producto'] ?></td>
                        <td><?= htmlspecialchars($prod['nombre']) ?></td>
                        <td>$<?= number_format($prod['precio'], 2) ?></td>
                        <td class="<?= $prod['stock'] <= 5 ? 'text-danger fw-bold' : '' ?>"><?= $prod['stock'] ?></td>
                        <td><?= htmlspecialchars($prod['categoria_nombre'] ?? 'Sin categoría') ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/producto/edit/<?= $prod['id_producto'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Editar</a>
                            <a href="<?= BASE_URL ?>/producto/delete/<?= $prod['id_producto'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar producto?')"><i class="fas fa-trash"></i> Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>