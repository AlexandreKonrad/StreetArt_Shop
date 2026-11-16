<?php
require_once ROOT_PATH . '/view/includes/header.php';
$categories      = $categories ?? [];
$editingCategory = $editingCategory ?? null;
?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-warning fw-bold">
                <?= $editingCategory ? 'Editar Categoria #' . $editingCategory->categoryId : 'Nova Categoria' ?>
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/index.php?module=category&action=save" method="POST">
                    <?php if ($editingCategory): ?>
                        <input type="hidden" name="categoryId" value="<?= $editingCategory->categoryId ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Nome da Categoria *</label>
                        <input type="text" name="categoryName" class="form-control" required minlength="3"
                               value="<?= htmlspecialchars($editingCategory->categoryName ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea name="categoryDescription" rows="3" class="form-control"><?= htmlspecialchars($editingCategory->categoryDescription ?? '') ?></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning fw-bold">Salvar Categoria</button>
                        <?php if ($editingCategory): ?>
                            <a href="<?= BASE_URL ?>/index.php?module=category&action=manage" class="btn btn-outline-secondary btn-sm">Cancelar Edição</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Categorias Cadastradas</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td>#<?= $cat->categoryId ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($cat->categoryName) ?></td>
                                <td class="small text-muted"><?= htmlspecialchars($cat->categoryDescription) ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= BASE_URL ?>/index.php?module=category&action=manage&editId=<?= $cat->categoryId ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                    <a href="<?= BASE_URL ?>/index.php?module=category&action=delete&id=<?= $cat->categoryId ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Tem certeza que deseja excluir esta categoria?');">Excluir</a>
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