<?php require_once ROOT_PATH . '/view/includes/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-warning fw-bold">Fale Conosco</div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/index.php?module=domain&action=sendContact" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Seu Nome *</label>
                        <input type="text" name="contactName" class="form-control" required minlength="3">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Seu E-mail *</label>
                        <input type="email" name="contactEmail" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Assunto *</label>
                        <input type="text" name="contactSubject" class="form-control" required minlength="3">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mensagem *</label>
                        <textarea name="contactMessage" rows="4" class="form-control" required minlength="10"></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-bold">Enviar Mensagem</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once ROOT_PATH . '/view/includes/footer.php'; ?>