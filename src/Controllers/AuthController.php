<?php
session_start();

require_once __DIR__ . '/../Services/AuthService.php';
require_once __DIR__ . '/../Helpers/Validation.php';

class AuthController
{
    private $authService;

    public function __construct($pdo)
    {
        $this->authService = new AuthService($pdo);
    }

    public function login($data)
    {
        $email = trim($data['email'] ?? '');
        $password = trim($data['password'] ?? '');

        if (!Validation::required($email) || !Validation::email($email)) {
            $_SESSION['error'] = "Email invalide.";
            return false;
        }

        if (!Validation::required($password)) {
            $_SESSION['error'] = "Mot de passe requis.";
            return false;
        }

        if ($this->authService->login($email, $password)) {
            header("Location: index.php?page=books");
            exit;
        } else {
            $_SESSION['error'] = "Email ou mot de passe incorrect.";
            return false;
        }
    }

    public function signup($data)
    {
        $firstName = trim($data['firstName'] ?? '');
        $lastName  = trim($data['lastName'] ?? '');
        $email     = trim($data['email'] ?? '');
        $password  = trim($data['password'] ?? '');
        $confirm   = trim($data['confirm'] ?? '');

        if (!Validation::required($firstName) || !Validation::required($lastName)) {
            $_SESSION['error'] = "Nom et prénom requis.";
            return false;
        }

        if (!Validation::required($email) || !Validation::email($email)) {
            $_SESSION['error'] = "Email invalide.";
            return false;
        }

        if (!Validation::required($password) || !Validation::minLength($password, 6)) {
            $_SESSION['error'] = "Mot de passe trop court (min 6 caractères).";
            return false;
        }

        if (!Validation::match($password, $confirm)) {
            $_SESSION['error'] = "Les mots de passe ne correspondent pas.";
            return false;
        }

        if ($this->authService->signup($firstName, $lastName, $email, $password)) {
            $_SESSION['success'] = "Inscription réussie. Vous pouvez vous connecter.";
            header("Location: index.php?page=login");
            exit;
        } else {
            $_SESSION['error'] = "Email déjà utilisé.";
            return false;
        }
    }

    public function logout()
    {
        $this->authService->logout();
        header("Location: index.php?page=login");
        exit;
    }
}
