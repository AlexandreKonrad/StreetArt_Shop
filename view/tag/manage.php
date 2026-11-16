<?php
$tags = $tags ?? [];

require_once ROOT_PATH . '/view/includes/header.php';
?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-warning fw-bold">Nova Tag Técnica</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/index.php?module=tag&action=save" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nome da Tag *</label>
                        <input type="text" name="tagName" class="form-control" required minlength="2" placeholder="Ex: Baixa Pressão">
                    </div>
                    <button type="submit" class="btn btn-warning w-100 fw-bold">Adicionar Tag</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Tags Disponíveis para Produtos</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Tag</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tags as $t): ?>
                            <tr>
                                <td>#<?= $t->tagId ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($t->tagName) ?></span></td>
                                <td class="text-end">
                                    <a href="<?= BASE_URL ?>/index.php?module=tag&action=delete&id=<?= $t->tagId ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Excluir esta tag removerá seu vínculo dos produtos. Confirmar?');">Excluir</a>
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