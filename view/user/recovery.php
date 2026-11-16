<?php require_once ROOT_PATH . '/view/includes/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-warning fw-bold">Recuperação de Senha</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/index.php?module=user&action=sendRecovery" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Informe o e-mail cadastrado</label>
                        <input type="email" name="userEmail" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Gerar Link de Recuperação</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once ROOT_PATH . '/view/includes/footer.php'; ?>