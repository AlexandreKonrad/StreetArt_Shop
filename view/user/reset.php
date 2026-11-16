<?php require_once ROOT_PATH . '/view/includes/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-warning fw-bold">Definir Nova Senha</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/index.php?module=user&action=resetPassword" method="POST">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label">Nova Senha (mín. 6 caracteres)</label>
                        <input type="password" name="userPassword" class="form-control" required minlength="6">
                    </div>
                    <button type="submit" class="btn btn-success w-100">Salvar Nova Senha</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once ROOT_PATH . '/view/includes/footer.php'; ?>