<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AI Studio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="bg-dark text-white p-3">
    <div class="container d-flex justify-content-between align-items-center">
        <h1 class="h4 mb-0">AI Studio</h1>
        <nav>
            <a class="text-white me-2" href="index.php">Inicio</a>
            <a class="text-white me-2" href="platos.php">Platos</a>
            <?php
            if (session_status() === PHP_SESSION_NONE) session_start();
            $user = $_SESSION['user'] ?? null;
            if ($user):
            ?>
                <span class="me-2">Hola, <?php echo htmlspecialchars($user['name']); ?></span>
                <?php if (($user['role'] ?? '') === 'admin'): ?><a class="text-white me-2" href="admin.php">Admin</a><?php endif; ?>
                <a class="text-white" href="logout.php">Salir</a>
            <?php else: ?>
                <a class="text-white me-2" href="login.php">Login</a>
                <a class="text-white" href="register.php">Registro</a>
            <?php endif; ?>
        </nav>
    </div>
</header>