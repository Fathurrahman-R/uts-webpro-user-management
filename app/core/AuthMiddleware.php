<?php

function AuthRequired()
{
    if (!isset($_SESSION['user'])) {
        $_SESSION['controller'] = 'auth';
        $_SESSION['action'] = 'login';
        header('Location: index.php');
        exit;
    }
}
