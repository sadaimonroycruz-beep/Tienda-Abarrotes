<?php
$user = $data['user'] ?? [];
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow" style="background-color: #8b295f;">
    <div class="container">
        <span class="navbar-brand d-flex align-items-center">
            <i class="bi bi-person-circle me-2"></i>
            Mi perfil
        </span>

        <div class="d-flex align-items-center">
            <span class="text-white me-3">
                <?= htmlspecialchars($user['first_name'] ?? '') ?>
            </span>

            <a href="<?= BASE_URL ?>/logout" class="btn btn-outline-light btn-sm">
                Salir
            </a>
        </div>
    </div>
</nav>

<!-- CONTENIDO -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="card shadow border-0" style="border-radius: 15px;">
                
                <!-- HEADER -->
                <div class="card-header text-white" style="background:#8b295f;">
                    <h4 class="mb-0">Editar Perfil</h4>
                </div>

                <div class="card-body">

                    <!-- ALERTAS -->
                    <?php if (!empty($data['flash'])): ?>
                        <div class="alert alert-<?= $data['flash']['type'] ?>">
                            <?= $data['flash']['message'] ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= BASE_URL ?>/update_profile" method="POST" enctype="multipart/form-data">

                        <!-- NOMBRE -->
                        <div class="mb-3">
                            <label class="fw-semibold" style="color:#8b295f;">Nombre</label>
                            <input type="text" name="first_name" class="form-control"
                                value="<?= htmlspecialchars($user['first_name'] ?? '') ?>" required>
                        </div>

                        <!-- APELLIDO -->
                        <div class="mb-3">
                            <label class="fw-semibold" style="color:#8b295f;">Apellidos</label>
                            <input type="text" name="last_name" class="form-control"
                                value="<?= htmlspecialchars($user['last_name'] ?? '') ?>" required>
                        </div>

                        <!-- CONTRASEÑA ACTUAL -->
                        <div class="mb-3">
                            <label class="fw-semibold" style="color:#8b295f;">Contraseña actual</label>
                            <input type="password" name="current_password" class="form-control">
                        </div>

                        <!-- NUEVA -->
                        <div class="mb-3">
                            <label class="fw-semibold" style="color:#8b295f;">Nueva contraseña</label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <!-- CONFIRMAR -->
                        <div class="mb-3">
                            <label class="fw-semibold" style="color:#8b295f;">Confirmar contraseña</label>
                            <input type="password" name="password_confirm" class="form-control">
                        </div>

                        <!-- FOTO -->
                        <div class="mb-3 text-center">
                            <label class="d-block mb-2 fw-semibold" style="color:#8b295f;">Foto de perfil</label>

                            <?php if (!empty($user['profile_photo'])): ?>
                                <img src="<?= htmlspecialchars($user['profile_photo']) ?>"
                                     class="rounded-circle mb-2"
                                     style="width:100px;height:100px;object-fit:cover;">
                            <?php else: ?>
                                <i class="bi bi-person-circle fs-1" style="color:#8b295f;"></i>
                            <?php endif; ?>

                            <input type="file" name="profile_photo" class="form-control mt-2">
                        </div>

                        <!-- BOTONES -->
                        <div class="d-flex justify-content-between">
                            <a href="<?= BASE_URL ?>/dashboard" class="btn btn-outline-secondary">
                                Volver
                            </a>

                            <button class="btn text-white" style="background:#8b295f;">
                                Guardar cambios
                            </button>
                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>
</div>