<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../vendor/autoload.php'; // autoload PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class AuthController
{

    private $user;

    public function __construct()
    {
        $this->user = new User();
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            if ($this->user->findByUsername($username)) {
                $_SESSION['controller'] = 'auth';
                $_SESSION['action'] = 'register';
                header('Location: index.php');
                exit;
            }
            if ($_POST['password'] !== $_POST['confirm_password']) {
                $_SESSION['controller'] = 'auth';
                $_SESSION['action'] = 'register';
                header('Location: index.php');
                exit;
            }

            $token = $this->user->register($_POST);

            if (!$token) {
                $_SESSION['controller'] = 'auth';
                $_SESSION['action'] = 'login';
                header('Location: index.php');
                exit;
            }
            if ($this->sendActivationEmail($username, $token)) {
                $success = "Registrasi berhasil! Silakan cek email kamu untuk aktivasi akun.";
            } else {
                $error = "Registrasi berhasil, tapi gagal mengirim email aktivasi.";
            }
            $_SESSION['controller'] = 'auth';
            $_SESSION['action'] = 'login';
            header('Location: index.php');
            exit;
        }
        include __DIR__ . '/../views/auth/register.php';
    }

    private function sendActivationEmail($username, $token)
    {
        $mail = new PHPMailer(true);

        try {
            // Konfigurasi SMTP
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';     // bisa diganti sesuai provider
            $mail->SMTPAuth   = true;
            $mail->Username   = 'paaturrizki1065@gmail.com'; // Ganti dengan email kamu
            $mail->Password   = 'zxftgiimspucchoe';  // Gunakan App Password Gmail
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Pengirim & penerima
            $mail->setFrom('paaturrizki1065@gmail.com', 'Aplikasi Gudang xx');
            $mail->addAddress($username);

            // Konten Email
            $mail->isHTML(true);
            $mail->Subject = 'Aktivasi Akun Kamu';
            $activationLink = "http://localhost/uts-usermgmt/index.php?controller=auth&action=activate&token=$token";

            $mail->Body = "
                <h3>Halo!</h3>
                <p>Terima kasih telah mendaftar. Klik link di bawah ini untuk mengaktifkan akun kamu:</p>
                <p><a href='$activationLink'>Aktifkan akun</a></p>
                <p>Jika kamu tidak merasa mendaftar, abaikan email ini.</p>
            ";

            // Kirim email
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Mailer Error: {$mail->ErrorInfo}");
            return false;
        }
    }

    public function activate()
    {
        $token = $_GET['token'] ?? '';

        if ($this->user->activate($token)) {
            $success = "Akun kamu berhasil diaktifkan! Sekarang kamu bisa login.";
        } else {
            $error = "Token aktivasi tidak valid atau sudah digunakan.";
        }

        include __DIR__ . '/../views/auth/login.php';
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = $this->user->findByUsername($username);
            if ($user && password_verify($password, $user[0]['password'])) {
                $_SESSION['user'] = [
                    'id' => $user[0]['id'],
                    'name' => $user[0]['fullname'],
                    'username' => $user[0]['username']
                ];
                if ($user[0]['status'] === 'ACTIVE') {
                    $_SESSION['controller'] = 'product';
                    $_SESSION['action'] = 'index';
                    header("Location: index.php");
                    exit;
                } else {
                    $error = "Akun belum diaktivasi";
                }
            } else {
                foreach ($user as $u => $i) {
                    echo $i;
                }
            }
        }

        include __DIR__ . '/../views/auth/login.php';
    }

    public function forgot()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $username = $_POST['username'];
            $user = $this->user->findByUsername($username);
            if (!$user) {
                $error = "username tidak ditemukan";
                include __DIR__ . '/../views/auth/forgot.php';
                return;
            }

            $token = $this->user->createResetToken($username);

            $this->sendResetPassLink($username, $token);
            $success = "Link reset password berhasil dikirim";
            include __DIR__ . '/../views/auth/forgot.php';
            return;
        }
        include __DIR__ . '/../views/auth/forgot.php';
    }

    public function sendResetPassLink($username, $token)
    {
        $mail = new PHPMailer(true);

        try {
            // Konfigurasi SMTP
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'paaturrizki1065@gmail.com';
            $mail->Password   = 'zxftgiimspucchoe';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Pengirim & penerima
            $mail->setFrom('paaturrizki1065@gmail.com', 'Aplikasi Gudang xx');
            $mail->addAddress($username);

            // Konten Email
            $mail->isHTML(true);
            $mail->Subject = 'Reset Password';
            $resetLink = "http://localhost/uts-usermgmt/index.php?controller=auth&action=reset&token=$token";

            $mail->Body = "
                <h3>Halo!</h3>
                <p>Silahkan tekan link dibawah ini untuk reset password kamu:</p>
                <p><a href='$resetLink'>Reset Password</a></p>
                <p>Jika kamu tidak merasa mendaftar, abaikan email ini.</p>
            ";

            // Kirim email
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Mailer Error: {$mail->ErrorInfo}");
            return false;
        }
    }

    public function reset()
    {
        $token = $_GET['token'] ?? null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['token'];
            $password = $_POST['password'];
            $confirm = $_POST['confirm_password'];

            if ($password !== $confirm) {
                $error = "Password dan konfirmasi tidak cocok.";
                include __DIR__ . '/../views/auth/reset.php';
                return;
            }

            $user = $this->user->findByResetToken($token);
            if (!$user) {
                $error = "Token tidak valid atau sudah kedaluwarsa.";
                $_SESSION['controller'] = 'auth';
                $_SESSION['action'] = 'login';
                header("Location: index.php");
                exit;
            }

            $this->user->resetPassword($user[0]['id'], $password);
            $success = "Password berhasil diperbarui. Silakan login.";
            include __DIR__ . '/../views/auth/login.php';
            return;
        }

        include __DIR__ . '/../views/auth/reset.php';
    }

    public function logout()
    {
        session_start();
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
