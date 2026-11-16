<?php

class CategoryController
{
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    private function requireAdmin(): void
    {
        if (UserRole::fromString($_SESSION['userRole'] ?? null) !== UserRole::ADMIN) {
            Logger::log('category', 'access_denied', 'Tentativa de acesso restrito sem permissão ADMIN');
            $_SESSION['flash_error'] = 'Acesso restrito a administradores';
            header('Location: ' . BASE_URL . '/index.php?module=product&action=list');
            exit;
        }
    }

    public function manage(): void
    {
        $this->requireAdmin();

        $categories = $this->categoryModel->findAll();
        $editingCategory = null;

        if (!empty($_GET['editId'])) $editingCategory = $this->categoryModel->findById((int)$_GET['editId']);

        $pageTitle = 'Gerenciar Categorias | StreetArt Shop';
        require_once ROOT_PATH . '/view/category/manage.php';
    }

    public function save(): void
    {
        $this->requireAdmin();

        $dto = CategoryDTO::fromRequest($_POST);

        if (strlen($dto->categoryName) < 3) {
            $_SESSION['flash_error'] = 'O nome da categoria deve ter pelo menos 3 caracteres.';
            header('Location: ' . BASE_URL . '/index.php?module=category&action=manage');
            exit;
        }

        if ($this->categoryModel->save($dto)) {
            Logger::log('category', 'save', "Categoria salva: {$dto->categoryName}");
            $_SESSION['flash_success'] = 'Categoria salva com sucesso!';
        } else {
            $_SESSION['flash_error'] = 'Erro ao salvar categoria';
        }

        header('Location: ' . BASE_URL . '/index.php?module=category&action=manage');
        exit;
    }

    public function delete(): void
    {
        $this->requireAdmin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            try {
                $this->categoryModel->delete($id);
                Logger::log('category', 'delete', "Categoria ID #{$id} removida");
                $_SESSION['flash_success'] = 'Categoria excluída com sucesso!';
            } catch (PDOException $e) {
                Logger::log('category', 'delete_error', "Restrição FK na categoria ID #{$id}");
                $_SESSION['flash_error'] = 'Não é possível excluir esta categoria pois existem produtos vinculados a ela';
            }
        }

        header('Location: ' . BASE_URL . '/index.php?module=category&action=manage');
        exit;
    }
}