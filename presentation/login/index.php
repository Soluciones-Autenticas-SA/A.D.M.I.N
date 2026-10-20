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
        'invalid' => __t('login_invalid'),
        'database' => __t('login_database_error'),
        default => __t('login_empty_fields'),
    };
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__t('login'), ENT_QUOTES, 'UTF-8') ?> A.D.M.I.N.</title>
    <link rel="stylesheet" href="../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/custom-fonts.css">
    <link rel="icon" href="../assets/favicon_ADMIN/favicon.ico" type="image/ico">
</head>
<body class="vh-100 d-flex justify-content-center align-items-center bg-light">
    <?php require __DIR__ . '/../selector_idioma.php'; ?>
    <div class="card p-4 shadow-sm" style="max-width: 400px; width: 100%;">
        <img src="../assets/ITI-logo.png" class="img-fluid align-self-center mb-3" alt="ITI CETP" />
        <h1 class="text-center"><?= htmlspecialchars(__t('login'), ENT_QUOTES, 'UTF-8') ?> A.D.M.I.N.</h1>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="../../business/verificacion.php" method="post">
            <div class="form-group">
                <label for="cedula"><?= htmlspecialchars(__t('identity_card'), ENT_QUOTES, 'UTF-8') ?></label>
                <input type="text" class="form-control" id="cedula" name="cedula" autocomplete="username" inputmode="numeric" pattern="[0-9]+" maxlength="20" data-numeric-only required>
            </div>
            <div class="form-group">
                <label for="password"><?= htmlspecialchars(__t('password'), ENT_QUOTES, 'UTF-8') ?></label>
                <input type="password" class="form-control mb-3" id="contraseña" name="password" required>
            </div>
            <button type="submit" class="btn btn-success btn-lg"><?= htmlspecialchars(__t('login'), ENT_QUOTES, 'UTF-8') ?></button>
        </form>
    </div>
    <script src="../assets/numeric-input.js"></script>
</body>
</html>
