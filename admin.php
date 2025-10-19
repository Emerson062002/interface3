<?php
require_once 'includes/auth.php';
require_once 'includes/header.php';
require_admin();

$dataFile = __DIR__ . '/data/platos.json';
$platos = json_decode(file_get_contents($dataFile), true) ?: [];

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Manejar subida de imagen simple
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    if ($titulo === '') {
        $message = 'El título es requerido.';
    } else {
        $nextId = 1;
        foreach ($platos as $p) { if ($p['id'] >= $nextId) $nextId = $p['id'] + 1; }

        $imagenPath = '';
        if (!empty($_FILES['imagen']['tmp_name'])) {
            $targetDir = __DIR__ . '/assets/images/';
            if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
            $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $imagenName = 'plato_' . $nextId . '.' . $ext;
            $dest = $targetDir . $imagenName;
            move_uploaded_file($_FILES['imagen']['tmp_name'], $dest);
            $imagenPath = 'assets/images/' . $imagenName;
        }

        $nuevo = ['id' => $nextId, 'titulo' => $titulo, 'imagen' => $imagenPath, 'descripcion' => $descripcion];
        $platos[] = $nuevo;
        file_put_contents($dataFile, json_encode($platos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $message = 'Plato agregado.';
    }
}
?>

<main class="container mt-4">
    <h2>Panel admin</h2>
    <?php if ($message): ?><div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="mb-4">
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input class="form-control" name="titulo" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea class="form-control" name="descripcion"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Imagen</label>
            <input class="form-control" type="file" name="imagen" accept="image/*">
        </div>
        <button class="btn btn-primary">Agregar plato</button>
    </form>

    <h3>Platos actuales</h3>
    <div class="row">
        <?php foreach ($platos as $p): ?>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <?php if (!empty($p['imagen'])): ?><img src="<?php echo htmlspecialchars($p['imagen']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p['titulo']); ?>"><?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($p['titulo']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($p['descripcion']); ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
