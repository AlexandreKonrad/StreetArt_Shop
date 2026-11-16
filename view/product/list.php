<?php
$products   = $products ?? [];
$categories = $categories ?? [];
$brands     = $brands ?? [];
$categoryId = $categoryId ?? null;
$brandId    = $brandId ?? null;

require_once ROOT_PATH . '/view/includes/header.php';
?>

<div class="p-4 mb-4 bg-dark text-white rounded-3 shadow-sm">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h1 class="display-6 fw-bold text-warning">StreetArt Shop — Galeria & Insumos</h1>
            <p class="lead mb-0 small">Sprays de baixa pressão, marcadores permanentes, caps profissionais e gravuras assinadas.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="<?= BASE_URL ?>/index.php?module=brand&action=list" class="btn btn-outline-warning btn-sm">
                Conhecer Artistas & Marcas
            </a>
        </div>
    </div>
</div>

<form method="GET" action="<?= BASE_URL ?>/index.php" class="row g-2 mb-4 align-items-end bg-white p-3 rounded shadow-sm">
    <input type="hidden" name="module" value="product">
    <input type="hidden" name="action" value="list">

    <div class="col-md-5">
        <label class="form-label small fw-bold">Filtrar por Categoria</label>
        <select name="categoryId" class="form-select form-select-sm">
            <option value="">Todas as Categorias</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat->categoryId ?>" <?= ($categoryId === $cat->categoryId) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat->categoryName) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-5">
        <label class="form-label small fw-bold">Filtrar por Artista / Marca</label>
        <select name="brandId" class="form-select form-select-sm">
            <option value="">Todos os Artistas & Marcas</option>
            <?php foreach ($brands as $b): ?>
                <option value="<?= $b->brandId ?>" <?= ($brandId === $b->brandId) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($b->brandName) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-dark btn-sm fw-bold">Filtrar</button>
    </div>
</form>

<div class="row g-4">
    <?php if (empty($products)): ?>
        <div class="col-12">
            <div class="alert alert-secondary text-center">Nenhum produto encontrado para o filtro selecionado</div>
        </div>
    <?php endif; ?>

    <?php foreach ($products as $p): ?>
        <div class="col-md-3">
            <div class="card h-100 shadow-sm border-0">
                <img src="<?= BASE_URL . '/' . htmlspecialchars($p->productImage) ?>"
                     class="card-img-top" alt="<?= htmlspecialchars($p->productName) ?>"
                     style="height: 200px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="badge bg-dark text-warning"><?= htmlspecialchars($p->categoryName) ?></span>
                        <small class="text-muted"><?= htmlspecialchars($p->brandName) ?></small>
                    </div>
                    <h2 class="h6 fw-bold card-title"><?= htmlspecialchars($p->productName) ?></h2>

                    <div class="mb-2">
                        <?php foreach ($p->tags as $tag): ?>
                            <span class="badge bg-light text-dark border"><?= htmlspecialchars($tag->tagName) ?></span>
                        <?php endforeach; ?>
                    </div>

                    <p class="mt-auto mb-2 fs-5 fw-bold text-success">
                        R$ <?= number_format($p->productPrice, 2, ',', '.') ?>
                    </p>

                    <a href="<?= BASE_URL ?>/index.php?module=product&action=detail&id=<?= $p->productId ?>"
                       class="btn btn-warning btn-sm fw-bold w-100">
                        Ver Detalhes / Comprar
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once ROOT_PATH . '/view/includes/footer.php'; ?>