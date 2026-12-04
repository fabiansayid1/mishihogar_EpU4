<?php
declare(strict_types=1);

namespace App\controller;

use App\persistence\entity\Adoption;
use App\persistence\repository\RepositoryAdoption;
use App\persistence\repository\RepositoryCat;
use App\persistence\repository\RepositoryAdopter;
use App\utils\SimpleLogger;

class ControllerAdoption extends Controller
{
    private RepositoryAdoption $repo;
    private RepositoryCat $catRepo;
    private RepositoryAdopter $adopterRepo;

    public function __construct()
    {
        $this->repo = new RepositoryAdoption();
        $this->catRepo = new RepositoryCat();
        $this->adopterRepo = new RepositoryAdopter();
    }

    public function index(): void
    {
        $this->requireAuth();
        $adoptions = $this->repo->findAll();
        $this->render('adoption/MainAdoptionView', ['title' => 'Solicitudes de Adopción', 'adoptions' => $adoptions]);
    }

    public function createForm(): void
    {
        $this->requireAuth();
        $cats = $this->catRepo->findAll();
        $adopters = $this->adopterRepo->findAll();
        $this->render('adoption/dataAdoptionView', [
            'title' => 'Nueva Solicitud de Adopción',
            'adoption' => null,
            'cats' => $cats,
            'adopters' => $adopters,
        ]);
    }

    public function editForm(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $adoption = $this->repo->findById($id);
        if (!$adoption) {
            $this->redirect('adoptions');
        }
        $cats = $this->catRepo->findAll();
        $adopters = $this->adopterRepo->findAll();
        $this->render('adoption/dataAdoptionView', [
            'title' => 'Editar Solicitud de Adopción',
            'adoption' => $adoption,
            'cats' => $cats,
            'adopters' => $adopters,
        ]);
    }

    public function save(): void
    {
        $this->requireAuth();
        $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $adoption = new Adoption(
            $id,
            (int)($_POST['cat_id'] ?? 0),
            (int)($_POST['adopter_id'] ?? 0),
            $_POST['adoption_date'] ?? date('Y-m-d'),
            $_POST['status'] ?? 'Pendiente',
            trim($_POST['notes'] ?? '')
        );

        if ($id) {
            $this->repo->update($adoption);
            SimpleLogger::info("Solicitud de adopción actualizada ID: $id");
            $_SESSION['flash_success'] = 'Solicitud de adopción actualizada.';
        } else {
            $this->repo->save($adoption);
            SimpleLogger::info("Nueva solicitud de adopción creada para gato ID: " . $adoption->getCatId());
            $_SESSION['flash_success'] = 'Solicitud de adopción registrada.';
        }
        $this->redirect('adoptions');
    }

    public function delete(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $this->repo->delete($id);
        SimpleLogger::info("Solicitud de adopción eliminada ID: $id");
        $_SESSION['flash_success'] = 'Solicitud de adopción eliminada.';
        $this->redirect('adoptions');
    }
}
