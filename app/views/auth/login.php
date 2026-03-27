<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    height: 100vh;
    display: flex;
}

.left {
    width: 50%;
    background: linear-gradient(135deg, #911c66, #911c66);
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
}

.right {
    width: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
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
    <h1>BIENVENIDO  TIENDA CRUZ</h1>
</div>

<div class="right">

    <div class="form-box">

        <h3 class="mb-4">Iniciar sesión</h3>

        <form action="<?= BASE_URL ?>/process_login" method="POST">
            <input type="email" name="email" class="form-control" placeholder="Correo" required>
            <input type="password" name="password" class="form-control" placeholder="Contraseña" required>

            <button class="btn btn-dark w-100">Entrar</button>
        </form>

        <p class="mt-3">
            ¿No tienes cuenta? 
            <a href="<?= BASE_URL ?>/register">Regístrarse aqui </a>
        </p>

    </div>

</div>

</body>
</html>