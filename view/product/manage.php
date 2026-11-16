<?php
$products       = $products ?? [];
$categories     = $categories ?? [];
$brands         = $brands ?? [];
$tags           = $tags ?? [];
$editingProduct = $editingProduct ?? null;

require_once ROOT_PATH . '/view/includes/header.php';
?>

<div class="row">
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-warning fw-bold">
                <?= $editingProduct ? 'Editar Produto #' . $editingProduct->productId : 'Novo Produto' ?>
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/index.php?module=product&action=save" method="POST" enctype="multipart/form-data">
                    <?php if ($editingProduct): ?>
                        <input type="hidden" name="productId" value="<?= $editingProduct->productId ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Nome do Produto *</label>
                        <input type="text" name="productName" class="form-control" required minlength="3"
                               value="<?= htmlspecialchars($editingProduct->productName ?? '') ?>">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Categoria (1..n) *</label>
                            <select name="categoryId" class="form-select" required>
                                <option value="">Selecione...</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat->categoryId ?>"
                                        <?= (($editingProduct->categoryId ?? 0) === $cat->categoryId) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat->categoryName) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Artista / Marca (1..n) *</label>
                            <select name="brandId" class="form-select" required>
                                <option value="">Selecione...</option>
                                <?php foreach ($brands as $b): ?>
                                    <option value="<?= $b->brandId ?>"
                                        <?= (($editingProduct->brandId ?? 0) === $b->brandId) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($b->brandName) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Preço (R$) *</label>
                            <input type="number" step="0.01" min="0.01" name="productPrice" class="form-control" required
                                   value="<?= htmlspecialchars((string)($editingProduct->productPrice ?? '')) ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estoque *</label>
                            <input type="number" min="0" name="productStock" class="form-control" required
                                   value="<?= htmlspecialchars((string)($editingProduct->productStock ?? 0)) ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descrição Técnica *</label>
                        <textarea name="productDescription" rows="3" class="form-control" required><?= htmlspecialchars($editingProduct->productDescription ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Tags Associadas</label>
                        <div class="border rounded p-2 bg-light">
                            <?php foreach ($tags as $t): ?>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="tagIds[]"
                                           id="tag_<?= $t->tagId ?>" value="<?= $t->tagId ?>"
                                           <?= in_array($t->tagId, $editingProduct->tagIds ?? [], true) ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="tag_<?= $t->tagId ?>">
                                        <?= htmlspecialchars($t->tagName) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Imagem do Produto (JPG, PNG, WEBP)</label>
                        <input type="file" name="productImage" class="form-control" accept="image/jpeg,image/png,image/webp">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning fw-bold">Salvar Produto</button>
                        <?php if ($editingProduct): ?>
                            <a href="<?= BASE_URL ?>/index.php?module=product&action=manage" class="btn btn-outline-secondary btn-sm">Cancelar Edição</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Acervo de Produtos</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Foto</th>
                            <th>Produto / Tags</th>
                            <th>Categoria / Marca</th>
                            <th>Preço / Est.</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td>
                                    <img src="<?= BASE_URL . '/' . htmlspecialchars($p->productImage) ?>"
                                         width="44" height="44" class="rounded" style="object-fit: cover;">
                                </td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($p->productName) ?></div>
                                    <div>
                                        <?php foreach ($p->tags as $tag): ?>
                                            <span class="badge bg-secondary me-1"><?= htmlspecialchars($tag->tagName) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                                <td>
                                    <div><?= htmlspecialchars($p->categoryName) ?></div>
                                    <div class="text-muted"><?= htmlspecialchars($p->brandName) ?></div>
                                </td>
                                <td>
                                    <div class="fw-bold text-success">R$ <?= number_format($p->productPrice, 2, ',', '.') ?></div>
                                    <div class="text-muted"><?= $p->productStock ?> un.</div>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= BASE_URL ?>/index.php?module=product&action=manage&editId=<?= $p->productId ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                    <a href="<?= BASE_URL ?>/index.php?module=product&action=delete&id=<?= $p->productId ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Deseja realmente excluir este produto?');">Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/view/includes/footer.php'; ?>