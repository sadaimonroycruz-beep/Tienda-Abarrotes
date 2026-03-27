<div class="container mt-4">
    <h1><i class="fas fa-edit"></i> Editar Categoría</h1>
    <form action="<?= BASE_URL ?>/categoria/update/<?= $categoria['id'] ?>" method="POST">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($categoria['nombre']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($categoria['descripcion']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="<?= BASE_URL ?>/categoria/index" class="btn btn-secondary">Cancelar</a>
    </form>
</div>