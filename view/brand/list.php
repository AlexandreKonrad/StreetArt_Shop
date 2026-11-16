<?php
$brands = $brands ?? [];

require_once ROOT_PATH . '/view/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Artistas Urbanos & Marcas Parceiras</h1>
        <p class="text-muted mb-0">Coletivos de muralismo, grafiteiros autorais e fabricantes mundiais de sprays.</p>
    </div>
</div>

<div class="row g-4">
    <?php foreach ($brands as $b): ?>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <span class="badge bg-dark text-warning mb-2">📍 <?= htmlspecialchars($b->brandCity ?: 'Cena Global') ?></span>
                    <h2 class="h5 fw-bold card-title"><?= htmlspecialchars($b->brandName) ?></h2>
                    <p class="card-text text-secondary small"><?= nl2br(htmlspecialchars($b->brandBio)) ?></p>
                </div>
                <div class="card-footer bg-white border-0 pt-0">
                    <a href="<?= BASE_URL ?>/index.php?module=product&action=list&brandId=<?= $b->brandId ?>" class="btn btn-sm btn-outline-dark w-100">
                        Ver Obras & Produtos de <?= htmlspecialchars($b->brandName) ?>
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once ROOT_PATH . '/view/includes/footer.php'; ?>