<?php
$product = $product ?? new ProductDTO();

require_once ROOT_PATH . '/view/includes/header.php';
?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php?module=product&action=list">Catálogo</a></li>
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php?module=product&action=list&categoryId=<?= $product->categoryId ?>"><?= htmlspecialchars($product->categoryName) ?></a></li>
        <li class="breadcrumb-item active"><?= htmlspecialchars($product->productName) ?></li>
    </ol>
</nav>

<div class="card shadow-sm border-0">
    <div class="row g-0">
        <div class="col-md-5 p-4 text-center bg-white">
            <img src="<?= BASE_URL . '/' . htmlspecialchars($product->productImage) ?>"
                 alt="<?= htmlspecialchars($product->productName) ?>"
                 class="img-fluid rounded" style="max-height: 380px; object-fit: contain;">
        </div>
        <div class="col-md-7 p-4 d-flex flex-column">
            <div class="mb-2">
                <span class="badge bg-dark text-warning me-2"><?= htmlspecialchars($product->categoryName) ?></span>
                <span class="badge bg-secondary">Artista/Marca: <?= htmlspecialchars($product->brandName) ?></span>
            </div>

            <h1 class="h3 fw-bold mb-2"><?= htmlspecialchars($product->productName) ?></h1>

            <div class="mb-3">
                <?php foreach ($product->tags as $tag): ?>
                    <span class="badge bg-light text-dark border me-1">#<?= htmlspecialchars($tag->tagName) ?></span>
                <?php endforeach; ?>
            </div>

            <p class="text-secondary"><?= nl2br(htmlspecialchars($product->productDescription)) ?></p>

            <div class="mt-auto pt-3 border-top">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fs-3 fw-bold text-success">R$ <?= number_format($product->productPrice, 2, ',', '.') ?></span>
                    <span class="badge <?= $product->productStock > 0 ? 'bg-success' : 'bg-danger' ?>">
                        <?= $product->productStock > 0 ? "Em estoque ({$product->productStock} un.)" : 'Esgotado' ?>
                    </span>
                </div>

                <?php if ($product->productStock > 0): ?>
                    <a href="<?= BASE_URL ?>/index.php?module=app&action=workspace&addProductId=<?= $product->productId ?>"
                       class="btn btn-warning btn-lg w-100 fw-bold">
                        🛒 Adicionar ao Carrinho
                    </a>
                <?php else: ?>
                    <button class="btn btn-secondary btn-lg w-100" disabled>Produto Indisponível</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/view/includes/footer.php'; ?>