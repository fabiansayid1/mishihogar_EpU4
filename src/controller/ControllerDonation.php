<?php
declare(strict_types=1);

namespace App\controller;

use App\persistence\entity\Donation;
use App\persistence\repository\RepositoryDonation;
use App\utils\SimpleLogger;

class ControllerDonation extends Controller
{
    private RepositoryDonation $repo;

    public function __construct()
    {
        $this->repo = new RepositoryDonation();
    }

    public function publicInfo(): void
    {
        $donations = $this->repo->findAll();
        $this->render('public/donateInfoView', ['title' => 'Cómo Donar', 'donations' => $donations]);
    }

    public function index(): void
    {
        $this->requireAuth();
        $donations = $this->repo->findAll();
        $this->render('donation/MainDonationView', ['title' => 'Gestión de Donaciones', 'donations' => $donations]);
    }

    public function createForm(): void
    {
        $this->requireAuth();
        $this->render('donation/dataDonationView', ['title' => 'Registrar Donación', 'donation' => null]);
    }

    public function editForm(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $donation = $this->repo->findById($id);
        if (!$donation) {
            $this->redirect('donations');
        }
        $this->render('donation/dataDonationView', ['title' => 'Editar Donación', 'donation' => $donation]);
    }

    public function save(): void
    {
        $this->requireAuth();
        $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $donation = new Donation(
            $id,
            trim($_POST['donor_name'] ?? ''),
            $_POST['donation_type'] ?? 'Efectivo',
            (float)($_POST['amount'] ?? 0),
            trim($_POST['description'] ?? ''),
            $_POST['donation_date'] ?? date('Y-m-d')
        );

        if ($id) {
            $this->repo->update($donation);
            SimpleLogger::info("Donación actualizada ID: $id");
            $_SESSION['flash_success'] = 'Donación actualizada correctamente.';
        } else {
            $this->repo->save($donation);
            SimpleLogger::info("Nueva donación registrada de: " . $donation->getDonorName());
            $_SESSION['flash_success'] = 'Donación registrada correctamente.';
        }
        $this->redirect('donations');
    }

    public function delete(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $this->repo->delete($id);
        SimpleLogger::info("Donación eliminada ID: $id");
        $_SESSION['flash_success'] = 'Donación eliminada.';
        $this->redirect('donations');
    }
}
