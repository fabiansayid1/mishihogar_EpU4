<?php
declare(strict_types=1);

namespace App;

use App\controller\ControllerUser;
use App\controller\ControllerCat;
use App\controller\ControllerMedicalRecord;
use App\controller\ControllerAdopter;
use App\controller\ControllerAdoption;
use App\controller\ControllerDonation;
use App\utils\SimpleLogger;

class FrontController
{
    public function dispatch(): void
    {
        $route = $_GET['route'] ?? 'home';
        SimpleLogger::info("Acceso a ruta: $route");

        switch ($route) {
            case 'home':
                $title = 'Inicio - MishiHogar';
                require __DIR__ . '/../view/static/header.php';
                require __DIR__ . '/../view/static/navigator.php';
                require __DIR__ . '/../view/main.php';
                require __DIR__ . '/../view/static/footer.php';
                break;
            case 'catalog':
                (new ControllerCat())->publicCatalog();
                break;
            case 'about':
                $title = 'Nosotros - MishiHogar';
                require __DIR__ . '/../view/static/header.php';
                require __DIR__ . '/../view/static/navigator.php';
                require __DIR__ . '/../view/public/aboutView.php';
                require __DIR__ . '/../view/static/footer.php';
                break;
            case 'adopt_info':
                $title = 'Cómo Adoptar - MishiHogar';
                require __DIR__ . '/../view/static/header.php';
                require __DIR__ . '/../view/static/navigator.php';
                require __DIR__ . '/../view/public/adoptInfoView.php';
                require __DIR__ . '/../view/static/footer.php';
                break;
            case 'donate_info':
                (new ControllerDonation())->publicInfo();
                break;

            case 'login':
                (new ControllerUser())->showLogin();
                break;
            case 'authenticate':
                (new ControllerUser())->authenticate();
                break;
            case 'register':
                (new ControllerUser())->showRegister();
                break;
            case 'register_save':
                (new ControllerUser())->register();
                break;
            case 'logout':
                (new ControllerUser())->logout();
                break;

            case 'users':
                (new ControllerUser())->index();
                break;
            case 'users_create':
                (new ControllerUser())->createForm();
                break;
            case 'users_edit':
                (new ControllerUser())->editForm();
                break;
            case 'users_save':
                (new ControllerUser())->save();
                break;
            case 'users_delete':
                (new ControllerUser())->delete();
                break;

            case 'cats':
                (new ControllerCat())->index();
                break;
            case 'cats_create':
                (new ControllerCat())->createForm();
                break;
            case 'cats_edit':
                (new ControllerCat())->editForm();
                break;
            case 'cats_save':
                (new ControllerCat())->save();
                break;
            case 'cats_delete':
                (new ControllerCat())->delete();
                break;

            case 'medical':
                (new ControllerMedicalRecord())->index();
                break;
            case 'medical_create':
                (new ControllerMedicalRecord())->createForm();
                break;
            case 'medical_edit':
                (new ControllerMedicalRecord())->editForm();
                break;
            case 'medical_save':
                (new ControllerMedicalRecord())->save();
                break;
            case 'medical_delete':
                (new ControllerMedicalRecord())->delete();
                break;

            case 'adopters':
                (new ControllerAdopter())->index();
                break;
            case 'adopters_create':
                (new ControllerAdopter())->createForm();
                break;
            case 'adopters_edit':
                (new ControllerAdopter())->editForm();
                break;
            case 'adopters_save':
                (new ControllerAdopter())->save();
                break;
            case 'adopters_delete':
                (new ControllerAdopter())->delete();
                break;

            case 'adoptions':
                (new ControllerAdoption())->index();
                break;
            case 'adoptions_create':
                (new ControllerAdoption())->createForm();
                break;
            case 'adoptions_edit':
                (new ControllerAdoption())->editForm();
                break;
            case 'adoptions_save':
                (new ControllerAdoption())->save();
                break;
            case 'adoptions_delete':
                (new ControllerAdoption())->delete();
                break;

            case 'donations':
                (new ControllerDonation())->index();
                break;
            case 'donations_create':
                (new ControllerDonation())->createForm();
                break;
            case 'donations_edit':
                (new ControllerDonation())->editForm();
                break;
            case 'donations_save':
                (new ControllerDonation())->save();
                break;
            case 'donations_delete':
                (new ControllerDonation())->delete();
                break;

            default:
                http_response_code(404);
                echo "<h1>404 - Ruta no encontrada</h1><a href='index.php?route=home'>Volver al inicio</a>";
                break;
        }
    }
}
