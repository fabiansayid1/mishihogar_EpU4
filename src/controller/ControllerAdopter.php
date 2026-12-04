<?php
declare(strict_types=1);

namespace App\controller;

use App\persistence\entity\Adopter;
use App\persistence\repository\RepositoryAdopter;
use App\utils\SimpleLogger;

class ControllerAdopter extends Controller
{
    private RepositoryAdopter $repo;

    public function __construct()
    {
        $this->repo = new RepositoryAdopter();
    }

    public function index(): void
    {
        $this->requireAuth();
        $adopters = $this->repo->findAll();
        $this->render('adopter/MainAdopterView', ['title' => 'Gestión de Adoptantes', 'adopters' => $adopters]);
    }

    public function createForm(): void
    {
        $this->requireAuth();
        $this->render('adopter/dataAdopterView', ['title' => 'Nuevo Adoptante', 'adopter' => null]);
    }

    public function editForm(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $adopter = $this->repo->findById($id);
        if (!$adopter) {
            $this->redirect('adopters');
        }
        $this->render('adopter/dataAdopterView', ['title' => 'Editar Adoptante', 'adopter' => $adopter]);
    }

    public function save(): void
    {
        $this->requireAuth();
        $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $adopter = new Adopter(
            $id,
            trim($_POST['full_name'] ?? ''),
            trim($_POST['email'] ?? ''),
            trim($_POST['phone'] ?? ''),
            trim($_POST['address'] ?? ''),
            $_POST['housing_type'] ?? 'Casa'
        );

        try {
            if ($id) {
                $this->repo->update($adopter);
                SimpleLogger::info("Adoptante actualizado ID: $id");
                $_SESSION['flash_success'] = 'Adoptante actualizado correctamente.';
            } else {
                $this->repo->save($adopter);
                SimpleLogger::info("Nuevo adoptante registrado: " . $adopter->getFullName());
                $_SESSION['flash_success'] = 'Adoptante registrado correctamente.';
            }
        } catch (\PDOException $e) {
            SimpleLogger::error("Error al guardar adoptante: " . $e->getMessage());
            $_SESSION['flash_error'] = 'No se pudo guardar el adoptante (verifica que el correo no esté duplicado).';
        }
        $this->redirect('adopters');
    }

    public function delete(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $this->repo->delete($id);
        SimpleLogger::info("Adoptante eliminado ID: $id");
        $_SESSION['flash_success'] = 'Adoptante eliminado.';
        $this->redirect('adopters');
    }
}
