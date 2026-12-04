<?php
declare(strict_types=1);

namespace App\controller;

use App\persistence\entity\MedicalRecord;
use App\persistence\repository\RepositoryMedicalRecord;
use App\persistence\repository\RepositoryCat;
use App\utils\SimpleLogger;

class ControllerMedicalRecord extends Controller
{
    private RepositoryMedicalRecord $repo;
    private RepositoryCat $catRepo;

    public function __construct()
    {
        $this->repo = new RepositoryMedicalRecord();
        $this->catRepo = new RepositoryCat();
    }

    public function index(): void
    {
        $this->requireAuth();
        $records = $this->repo->findAll();
        $this->render('medical/MainMedicalView', ['title' => 'Controles Médicos y Vacunas', 'records' => $records]);
    }

    public function createForm(): void
    {
        $this->requireAuth();
        $cats = $this->catRepo->findAll();
        $this->render('medical/dataMedicalView', ['title' => 'Nuevo Control Médico', 'record' => null, 'cats' => $cats]);
    }

    public function editForm(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $record = $this->repo->findById($id);
        if (!$record) {
            $this->redirect('medical');
        }
        $cats = $this->catRepo->findAll();
        $this->render('medical/dataMedicalView', ['title' => 'Editar Control Médico', 'record' => $record, 'cats' => $cats]);
    }

    public function save(): void
    {
        $this->requireAuth();
        $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $record = new MedicalRecord(
            $id,
            (int)($_POST['cat_id'] ?? 0),
            trim($_POST['treatment_type'] ?? ''),
            $_POST['visit_date'] ?? date('Y-m-d'),
            trim($_POST['veterinarian'] ?? ''),
            trim($_POST['notes'] ?? '')
        );

        if ($id) {
            $this->repo->update($record);
            SimpleLogger::info("Control médico actualizado ID: $id");
            $_SESSION['flash_success'] = 'Control médico actualizado.';
        } else {
            $this->repo->save($record);
            SimpleLogger::info("Nuevo control médico registrado para gato ID: " . $record->getCatId());
            $_SESSION['flash_success'] = 'Control médico registrado.';
        }
        $this->redirect('medical');
    }

    public function delete(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $this->repo->delete($id);
        SimpleLogger::info("Control médico eliminado ID: $id");
        $_SESSION['flash_success'] = 'Control médico eliminado.';
        $this->redirect('medical');
    }
}
