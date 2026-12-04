<?php
declare(strict_types=1);

namespace App\controller;

use App\persistence\entity\Cat;
use App\persistence\repository\RepositoryCat;
use App\utils\SimpleLogger;

class ControllerCat extends Controller
{
    private RepositoryCat $repo;

    public function __construct()
    {
        $this->repo = new RepositoryCat();
    }

    public function publicCatalog(): void
    {
        $cats = $this->repo->findAll();
        $this->render('cat/publicCatalogView', ['title' => 'Catálogo de Adopción', 'cats' => $cats]);
    }

    public function index(): void
    {
        $this->requireAuth();
        $cats = $this->repo->findAll();
        $this->render('cat/MainCatView', ['title' => 'Administrar Gatos', 'cats' => $cats]);
    }

    public function createForm(): void
    {
        $this->requireAuth();
        $this->render('cat/dataCatView', ['title' => 'Registrar Gato', 'cat' => null]);
    }

    public function editForm(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $cat = $this->repo->findById($id);
        if (!$cat) {
            $this->redirect('cats');
        }
        $this->render('cat/dataCatView', ['title' => 'Editar Gato', 'cat' => $cat]);
    }

    public function save(): void
    {
        $this->requireAuth();
        $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $photoName = !empty($_POST['current_photo']) ? $_POST['current_photo'] : null;

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                $allowedMimes = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp',
                    'image/gif'  => 'gif',
                ];

                $ext = null;
                if (function_exists('mime_content_type')) {
                    $mimeType = @mime_content_type($_FILES['photo']['tmp_name']);
                    if ($mimeType && isset($allowedMimes[$mimeType])) {
                        $ext = $allowedMimes[$mimeType];
                    }
                }
                if (!$ext) {
                    $origExt = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
                    if (in_array($origExt, $allowedExts, true)) {
                        $ext = $origExt === 'jpeg' ? 'jpg' : $origExt;
                    }
                }

                if ($ext) {
                    $newFileName = uniqid('cat_', true) . '.' . $ext;
                    $uploadDir = __DIR__ . '/../../public/resources/img/cats/';

                    if (!is_dir($uploadDir)) {
                        @mkdir($uploadDir, 0775, true);
                    }

                    if (!is_writable($uploadDir)) {
                        @chmod($uploadDir, 0777);
                    }

                    if (is_writable($uploadDir) && move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $newFileName)) {
                        if ($photoName && !str_starts_with($photoName, 'http') && file_exists($uploadDir . $photoName)) {
                            @unlink($uploadDir . $photoName);
                        }
                        $photoName = $newFileName;
                    } else {
                        SimpleLogger::error("No se pudo escribir imagen en: $uploadDir");
                        $_SESSION['flash_error'] = 'No se pudo guardar la imagen en la carpeta del servidor. Verifica permisos de escritura (775/777) en public/resources/img/cats/.';
                    }
                } else {
                    $_SESSION['flash_error'] = 'Formato de imagen no permitido. Usa JPG, PNG, WebP o GIF.';
                }
            } else {
                $_SESSION['flash_error'] = 'Error al subir la imagen (código ' . $_FILES['photo']['error'] . ').';
            }
        }

        $cat = new Cat(
            $id,
            trim($_POST['name'] ?? ''),
            trim($_POST['breed'] ?? ''),
            (int)($_POST['age_months'] ?? 1),
            $_POST['gender'] ?? 'Macho',
            $_POST['status'] ?? 'Disponible',
            trim($_POST['description'] ?? ''),
            $photoName
        );

        if ($id) {
            $this->repo->update($cat);
            SimpleLogger::info("Gato actualizado ID: $id");
            $_SESSION['flash_success'] = 'Registro de gato actualizado.';
        } else {
            $this->repo->save($cat);
            SimpleLogger::info("Nuevo gato registrado: " . $cat->getName());
            $_SESSION['flash_success'] = 'Gato registrado correctamente.';
        }
        $this->redirect('cats');
    }

    public function delete(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $cat = $this->repo->findById($id);

        if ($cat && $cat->getPhoto() && !str_starts_with($cat->getPhoto(), 'http')) {
            $photoPath = __DIR__ . '/../../public/resources/img/cats/' . $cat->getPhoto();
            if (file_exists($photoPath)) {
                @unlink($photoPath);
            }
        }

        $this->repo->delete($id);
        SimpleLogger::info("Gato eliminado ID: $id");
        $_SESSION['flash_success'] = 'Gato eliminado del sistema.';
        $this->redirect('cats');
    }
}
