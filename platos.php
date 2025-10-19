<?php
require_once 'includes/header.php';

$dataFile = __DIR__ . '/data/platos.json';
$platos = json_decode(file_get_contents($dataFile), true) ?: [];
?>

<main class="container mt-4">
    <h2>Platos</h2>
    <div class="row">
    <?php foreach ($platos as $p): ?>
        <div class="col-md-4 mb-3">
            <div class="card">
                <?php if (!empty($p['imagen'])): ?><img src="<?php echo htmlspecialchars($p['imagen']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p['titulo']); ?>"><?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($p['titulo']); ?></h5>
                    <p class="card-text"><?php echo htmlspecialchars($p['descripcion']); ?></p>
                    <a class="btn btn-sm btn-primary" href="detalle_plato.php?id=<?php echo urlencode($p['id']); ?>">Ver detalle</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>