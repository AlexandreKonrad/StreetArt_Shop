<?php

class TagController
{
    private TagModel $tagModel;

    public function __construct()
    {
        $this->tagModel = new TagModel();
    }

    private function requireAdmin(): void
    {
        if (UserRole::fromString($_SESSION['userRole'] ?? null) !== UserRole::ADMIN) {
            Logger::log('tag', 'access_denied', 'Tentativa de acesso restrito sem permissão ADMIN');
            $_SESSION['flash_error'] = 'Acesso restrito a administradores';
            header('Location: ' . BASE_URL . '/index.php?module=product&action=list');
            exit;
        }
    }

    public function manage(): void
    {
        $this->requireAdmin();
        $tags = $this->tagModel->findAll();
        $pageTitle = 'Gerenciar Tags | StreetArt Shop';
        require_once ROOT_PATH . '/view/tag/manage.php';
    }

    public function save(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dto = TagDTO::fromRequest($_POST);
            if (strlen($dto->tagName) >= 2) {
                try {
                    $this->tagModel->save($dto);
                    Logger::log('tag', 'save', "Tag criada/atualizada: {$dto->tagName}");
                    $_SESSION['flash_success'] = 'Tag salva com sucesso!';
                } catch (PDOException $e) {
                    $_SESSION['flash_error'] = 'Esta tag já existe';
                }
            } else {
                $_SESSION['flash_error'] = 'O nome da tag deve ter pelo menos 2 caracteres';
            }
        }

        header('Location: ' . BASE_URL . '/index.php?module=tag&action=manage');
        exit;
    }

    public function delete(): void
    {
        $this->requireAdmin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->tagModel->delete($id);
            Logger::log('tag', 'delete', "Tag ID #{$id} excluída");
            $_SESSION['flash_success'] = 'Tag removida com sucesso!';
        }

        header('Location: ' . BASE_URL . '/index.php?module=tag&action=manage');
        exit;
    }
}