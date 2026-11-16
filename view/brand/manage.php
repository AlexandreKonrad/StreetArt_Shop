<?php
$brands       = $brands ?? [];
$editingBrand = $editingBrand ?? null;

require_once ROOT_PATH . '/view/includes/header.php';
?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-warning fw-bold">
                <?= $editingBrand ? 'Editar Artista/Marca #' . $editingBrand->brandId : 'Novo Artista / Marca' ?>
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/index.php?module=brand&action=save" method="POST">
                    <?php if ($editingBrand): ?>
                        <input type="hidden" name="brandId" value="<?= $editingBrand->brandId ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Nome do Artista / Marca *</label>
                        <input type="text" name="brandName" class="form-control" required minlength="2"
                               value="<?= htmlspecialchars($editingBrand->brandName ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Cidade / Origem</label>
                        <input type="text" name="brandCity" class="form-control" placeholder="Ex: Porto Alegre - RS"
                               value="<?= htmlspecialchars($editingBrand->brandCity ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Biografia / Histórico</label>
                        <textarea name="brandBio" rows="4" class="form-control"><?= htmlspecialchars($editingBrand->brandBio ?? '') ?></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning fw-bold">Salvar Registro</button>
                        <?php if ($editingBrand): ?>
                            <a href="<?= BASE_URL ?>/index.php?module=brand&action=manage" class="btn btn-outline-secondary btn-sm">Cancelar Edição</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Artistas e Marcas Cadastrados</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Cidade</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($brands as $b): ?>
                            <tr>
                                <td>#<?= $b->brandId ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($b->brandName) ?></td>
                                <td><?= htmlspecialchars($b->brandCity) ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= BASE_URL ?>/index.php?module=brand&action=manage&editId=<?= $b->brandId ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                    <a href="<?= BASE_URL ?>/index.php?module=brand&action=delete&id=<?= $b->brandId ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Deseja realmente excluir este artista/marca?');">Excluir</a>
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