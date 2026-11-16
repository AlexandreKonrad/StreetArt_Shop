<?php require_once ROOT_PATH . '/view/includes/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-warning fw-bold">Cadastro de Novo Usuário</div>
            <div class="card-body">
                <form id="formRegister" action="<?= BASE_URL ?>/index.php?module=user&action=register" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Nome Completo *</label>
                        <input type="text" name="userName" class="form-control" required minlength="3">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">E-mail *</label>
                        <input type="email" name="userEmail" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Senha (mín. 6 caracteres) *</label>
                            <input type="password" id="userPassword" name="userPassword" class="form-control" required minlength="6">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirmar Senha *</label>
                            <input type="password" id="userPasswordConfirm" name="userPasswordConfirm" class="form-control" required minlength="6">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto de Perfil (JPG, PNG ou WEBP - Máx. 2MB)</label>
                        <input type="file" name="userAvatar" class="form-control" accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="userAcceptTerms" id="userAcceptTerms" value="1" required>
                        <label class="form-check-label small" for="userAcceptTerms">
                            Li e concordo com os <a href="<?= BASE_URL ?>/index.php?module=domain&action=terms" target="_blank">Termos de Serviço, Política de Plágio e LGPD</a>. *
                        </label>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 fw-bold">Finalizar Cadastro</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('formRegister').addEventListener('submit', function(e) {
    const pass = document.getElementById('userPassword').value;
    const conf = document.getElementById('userPasswordConfirm').value;
    if (pass !== conf) {
        e.preventDefault();
        alert('As senhas digitadas não coincidem!');
    }
});
</script>
<?php require_once ROOT_PATH . '/view/includes/footer.php'; ?>