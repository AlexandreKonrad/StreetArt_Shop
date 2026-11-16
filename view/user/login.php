<?php require_once ROOT_PATH . '/view/includes/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-warning fw-bold">Acesso à Plataforma</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/index.php?module=user&action=login" method="POST">
                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" name="userEmail" class="form-control" required placeholder="seu@email.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Senha</label>
                        <input type="password" name="userPassword" class="form-control" required minlength="6">
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <a href="<?= BASE_URL ?>/index.php?module=user&action=recoveryForm" class="small">Esqueci minha senha</a>
                        <a href="<?= BASE_URL ?>/index.php?module=user&action=registerForm" class="small">Criar nova conta</a>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-bold">Entrar</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once ROOT_PATH . '/view/includes/footer.php'; ?>