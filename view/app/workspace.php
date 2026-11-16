<?php require_once ROOT_PATH . '/view/includes/header.php'; ?>

<div id="react-root" class="my-2">
    <div class="text-center py-5">
        <div class="spinner-border text-warning" role="status"></div>
        <p class="mt-2 text-muted small">Carregando módulo interativo (Carrinho & Consultor IA)...</p>
    </div>
</div>

<script>
    window.STREETART_CONFIG = {
        baseUrl: <?= json_encode(BASE_URL) ?>,
        userName: <?= json_encode($_SESSION['userName'] ?? 'Artista') ?>
    };
</script>
<script type="module" src="<?= BASE_URL ?>/public/js/app.bundle.js"></script>

<?php require_once ROOT_PATH . '/view/includes/footer.php'; ?>