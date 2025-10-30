<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../core/AuthMiddleWare.php';

class UserController
{
    private $user;

    public function __construct()
    {
        AuthRequired();
        $this->user = new User();
    }

    public function index()
    {
        $user = $this->user->find($_SESSION['user']['id']);
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->user->update($id, $_POST);
            $_SESSION['controller'] = 'user';
            $_SESSION['action'] = 'index';
            header('Location: index.php');
            exit;
        }
        $user = $this->user->find($id);
    }

    public function changePassword()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $_POST['old_password'];
            $new = $_POST['new_password'];
            $confirm = $_POST['confirm_password'];

            $user = $this->user->find($_SESSION['user']['id']);
            $check = $this->user->query("SELECT password FROM users WHERE id = ?", [$_SESSION['user']['id']])->fetch(PDO::FETCH_ASSOC);

            if (!password_verify($old, $check['password'])) {
                $error = "Password lama tidak cocok.";
                include __DIR__ . '/../views/profile/change_password.php';
                return;
            }

            if ($new !== $confirm) {
                $error = "Konfirmasi password baru tidak cocok.";
                include __DIR__ . '/../views/profile/change_password.php';
                return;
            }

            $this->user->updatePassword($_SESSION['user']['id'], $new);
            $_SESSION['controller'] = 'auth';
            $_SESSION['action'] = 'logout';
            header('Location: index.php');
            $success = "Password berhasil diubah.";
        }
    }
}
