<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><i class="fas fa-tags"></i> Categorías</h1>
        <a href="<?= BASE_URL ?>/categoria/create" class="btn btn-primary"><i class="fas fa-plus"></i> Nueva Categoría</a>
    </div>

    <?php if(empty($categorias)): ?>
        <div class="alert alert-info">No hay categorías registradas.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($categorias as $cat): ?>
                    <tr>
                        <td><?= $cat['id'] ?></td>
                        <td><?= htmlspecialchars($cat['nombre']) ?></td>
                        <td><?= htmlspecialchars($cat['descripcion']) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/categoria/edit/<?= $cat['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Editar</a>
                            <a href="<?= BASE_URL ?>/categoria/delete/<?= $cat['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta categoría?')"><i class="fas fa-trash"></i> Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>