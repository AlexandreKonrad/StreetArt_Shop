<?php

class BrandController
{
    private BrandModel $brandModel;

    public function __construct()
    {
        $this->brandModel = new BrandModel();
    }

    private function requireAdmin(): void
    {
        if (UserRole::fromString($_SESSION['userRole'] ?? null) !== UserRole::ADMIN) {
            Logger::log('brand', 'access_denied', 'Tentativa de acesso restrito sem permissão ADMIN');
            $_SESSION['flash_error'] = 'Acesso restrito a administradores';
            header('Location: ' . BASE_URL . '/index.php?module=brand&action=list');
            exit;
        }
    }

    public function list(): void
    {
        $brands = $this->brandModel->findAll();
        $pageTitle = 'Artistas & Marcas | StreetArt Shop';
        $pageDescription = 'Conheça os coletivos de graffiti, artistas visuais e fabricantes de sprays parceiros da StreetArt Shop.';
        require_once ROOT_PATH . '/view/brand/list.php';
    }

    public function manage(): void
    {
        $this->requireAdmin();

        $brands = $this->brandModel->findAll();
        $editingBrand = null;

        if (!empty($_GET['editId'])) $editingBrand = $this->brandModel->findById((int)$_GET['editId']);

        $pageTitle = 'Gerenciar Artistas & Marcas | StreetArt Shop';
        require_once ROOT_PATH . '/view/brand/manage.php';
    }

    public function save(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?module=brand&action=manage');
            exit;
        }

        $dto = BrandDTO::fromRequest($_POST);

        if (strlen($dto->brandName) < 2) {
            $_SESSION['flash_error'] = 'Informe um nome válido para o artista ou marca';
            header('Location: ' . BASE_URL . '/index.php?module=brand&action=manage');
            exit;
        }

        if ($this->brandModel->save($dto)) {
            Logger::log('brand', 'save', "Artista/Marca salvo: {$dto->brandName}");
            $_SESSION['flash_success'] = 'Artista/Marca salvo com sucesso!';
        } else {
            $_SESSION['flash_error'] = 'Erro ao salvar registro.';
        }

        header('Location: ' . BASE_URL . '/index.php?module=brand&action=manage');
        exit;
    }

    public function delete(): void
    {
        $this->requireAdmin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            try {
                $this->brandModel->delete($id);
                Logger::log('brand', 'delete', "Artista/Marca ID #{$id} removido");
                $_SESSION['flash_success'] = 'Registro excluído com sucesso!';
            } catch (PDOException $e) {
                Logger::log('brand', 'delete_error', "Restrição FK na marca ID #{$id}");
                $_SESSION['flash_error'] = 'Não é possível excluir este artista/marca pois há produtos vinculados a ele';
            }
        }

        header('Location: ' . BASE_URL . '/index.php?module=brand&action=manage');
        exit;
    }
}