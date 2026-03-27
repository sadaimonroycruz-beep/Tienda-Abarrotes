<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    height: 100vh;
    display: flex;
}

.left {
    width: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.right {
    width: 50%;
    background: linear-gradient(135deg, #9c1562, #9c1562);
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
}

.form-box {
    width: 80%;
    max-width: 350px;
}

input {
    margin-bottom: 15px;
}
</style>
</head>

<body>

<div class="left">

    <div class="form-box">

        <h3 class="mb-4">Crear cuenta</h3>

        <form action="<?= BASE_URL ?>/process_register" method="POST">
            <input type="text" name="first_name" class="form-control" placeholder="Nombre" required>
            <input type="text" name="last_name" class="form-control" placeholder="Apellido" required>
            <input type="email" name="email" class="form-control" placeholder="Correo" required>
            <input type="password" name="password" class="form-control" placeholder="Contraseña" required>

            <button class="btn btn-dark w-100">Registrarse</button>
        </form>

        <p class="mt-3">
            ¿Ya tienes cuenta?
            <a href="<?= BASE_URL ?>/login">Iniciar Sesion</a>
        </p>

    </div>

</div>

<div class="right">
    <h1>Únete a Nosotros  </h1>
</div>

</body>
</html>