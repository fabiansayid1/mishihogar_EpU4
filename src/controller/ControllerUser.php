<?php
declare(strict_types=1);

namespace App\controller;

use App\persistence\entity\User;
use App\persistence\repository\RepositoryUser;
use App\utils\SimpleLogger;

class ControllerUser extends Controller
{
    private RepositoryUser $repo;

    public function __construct()
    {
        $this->repo = new RepositoryUser();
    }

    public function showLogin(): void
    {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('cats');
        }
        $this->render('user/loginUserView', ['title' => 'Iniciar Sesión']);
    }

    public function authenticate(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->repo->findByEmail($email);
        if ($user && password_verify($password, $user->getPassword())) {
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['user_name'] = $user->getName();
            $_SESSION['user_email'] = $user->getEmail();
            $_SESSION['user_role'] = $user->getRole();
            SimpleLogger::info("Inicio de sesión exitoso.");
            $this->redirect('cats');
        }

        SimpleLogger::warning("Intento de inicio de sesión fallido para: $email");
        $_SESSION['flash_error'] = 'Correo o contraseña incorrectos.';
        $this->redirect('login');
    }

    public function showRegister(): void
    {
        $this->render('user/registerUserView', ['title' => 'Registro de Usuario']);
    }

    public function register(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || $email === '' || strlen($password) < 6) {
            $_SESSION['flash_error'] = 'Completa todos los campos (contraseña mínimo 6 caracteres).';
            $this->redirect('register');
        }

        if ($this->repo->findByEmail($email)) {
            $_SESSION['flash_error'] = 'El correo electrónico ya está registrado.';
            $this->redirect('register');
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $user = new User(null, $name, $email, $hashed, 'voluntario');
        $this->repo->save($user);

        SimpleLogger::info("Nuevo usuario registrado: $email");
        $_SESSION['flash_success'] = 'Cuenta creada correctamente. Ahora puedes iniciar sesión.';
        $this->redirect('login');
    }

    public function logout(): void
    {
        SimpleLogger::info("Cierre de sesión.");
        session_unset();
        session_destroy();
        $this->redirect('home');
    }

    public function index(): void
    {
        $this->requireAuth();
        $users = $this->repo->findAll();
        $this->render('user/MainUserView', ['title' => 'Gestión de Usuarios', 'users' => $users]);
    }

    public function createForm(): void
    {
        $this->requireAuth();
        $this->render('user/dataUserView', ['title' => 'Nuevo Usuario', 'user' => null]);
    }

    public function editForm(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $user = $this->repo->findById($id);
        if (!$user) {
            $this->redirect('users');
        }
        $this->render('user/dataUserView', ['title' => 'Editar Usuario', 'user' => $user]);
    }

    public function save(): void
    {
        $this->requireAuth();
        $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? 'voluntario';
        $password = $_POST['password'] ?? '';

        if ($id) {
            $hashed = $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : '';
            $user = new User($id, $name, $email, $hashed, $role);
            $this->repo->update($user);
            SimpleLogger::info("Usuario actualizado ID: $id");
            $_SESSION['flash_success'] = 'Usuario actualizado correctamente.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $user = new User(null, $name, $email, $hashed, $role);
            $this->repo->save($user);
            SimpleLogger::info("Usuario creado: $email");
            $_SESSION['flash_success'] = 'Usuario creado correctamente.';
        }
        $this->redirect('users');
    }

    public function delete(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        if ($id === (int)$_SESSION['user_id']) {
            $_SESSION['flash_error'] = 'No puedes eliminar tu propia cuenta en sesión.';
            $this->redirect('users');
        }
        $this->repo->delete($id);
        SimpleLogger::info("Usuario eliminado ID: $id");
        $_SESSION['flash_success'] = 'Usuario eliminado.';
        $this->redirect('users');
    }
}
