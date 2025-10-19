<?php
require_once 'includes/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$dataFile = __DIR__ . '/data/platos.json';
$platosList = json_decode(file_get_contents($dataFile), true) ?: [];
$plato = null;
foreach ($platosList as $p) { if ($p['id'] == $id) { $plato = $p; break; } }
?>

<main class="container mt-4">
<?php if ($plato): ?>
    <div class="row">
        <div class="col-md-6">
            <?php if (!empty($plato['imagen'])): ?><img src="<?php echo htmlspecialchars($plato['imagen']); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($plato['titulo']); ?>"><?php endif; ?>
        </div>
        <div class="col-md-6">
            <h2><?php echo htmlspecialchars($plato['titulo']); ?></h2>
            <p><?php echo htmlspecialchars($plato['descripcion']); ?></p>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-warning">Plato no encontrado.</div>
<?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>