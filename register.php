<?php
require_once 'includes/header.php';
require_once 'includes/auth.php';

$message = '';
// Nota: este registro no persiste; los usuarios están definidos en `includes/auth.php`.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = 'Registro simulado: el usuario se ha creado en memoria (no persistente). Inicia sesión con las credenciales definidas en el código o modifica includes/auth.php para añadirlos permanentemente.';
}
?>

<main class="container mt-4">
    <h2>Registro</h2>
    <?php if ($message): ?><div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
    <form method="post" action="register.php" class="w-50">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input class="form-control" type="text" name="name" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input class="form-control" type="password" name="password" required>
        </div>
        <button class="btn btn-primary">Registrarse (simulado)</button>
    </form>
</main>

<?php include 'includes/footer.php'; ?>