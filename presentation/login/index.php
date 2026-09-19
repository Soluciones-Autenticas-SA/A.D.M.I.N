<?php
session_start();

require_once __DIR__ . '/../../data/users.php';
require_once __DIR__ . '/../../data/paths.php';

// Si ya hay sesión activa, redirigir según el rol sin mostrar el form
if (isset($_SESSION['user_id'])) {
    header('Location: ' . $userService->redirectForRole($_SESSION['user_id']));
    exit;
}

$error = '';
if (isset($_GET['error'])) {
    $error = match ($_GET['error']) {
        'invalid' => 'Credenciales incorrectas.',
        'database' => 'No se pudo conectar con la base de datos.',
        default => 'Completá ambos campos.',
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login A.D.M.I.N.</title>
    <link rel="stylesheet" href="../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/custom-fonts.css">
    <link rel="icon" href="../assets/favicon_ADMIN/favicon.ico" type="image/ico">
</head>
<body class="vh-100 d-flex justify-content-center align-items-center bg-light">
    <div class="card p-4 shadow-sm" style="max-width: 400px; width: 100%;">
        <h1>Login A.D.M.I.N.</h1>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="../../business/verificacion.php" method="post">
            <div class="form-group">
                <label for="username">Usuario:</label>
                <input type="text" class="form-control" id="usuario" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" class="form-control mb-3" id="contraseña" name="password" required>
            </div>
            <button type="submit" class="btn btn-success btn-lg">Login</button>
        </form>
    </div>
</body>
</html>
