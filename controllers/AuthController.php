<?php
// controllers/AuthController.php

class AuthController {

    private AuthService $authService;

    public function __construct() {
        $this->authService = new AuthService();
    }

    // ----------------------------------------------------------------
    // Afficher le formulaire de connexion
    // ----------------------------------------------------------------
    public function showLogin(): void {
        // Si déjà connecté → rediriger vers le bon dashboard
        if (AuthService::estConnecte()) {
            $this->redirigerSelonRole($_SESSION['role']);
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    // ----------------------------------------------------------------
    // Traiter la connexion (POST)
    // ----------------------------------------------------------------
    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?controller=auth&action=login');
            exit;
        }

        $email      = trim($_POST['email']      ?? '');
        $motDePasse = trim($_POST['mot_de_passe'] ?? '');

        $resultat = $this->authService->connecter($email, $motDePasse);

        if ($resultat['success']) {
            $this->redirigerSelonRole($resultat['role']);
        } else {
            // Retour au formulaire avec message d'erreur
            $erreur = $resultat['message'];
            require_once __DIR__ . '/../views/auth/login.php';
        }
    }

    // ----------------------------------------------------------------
    // Déconnexion
    // ----------------------------------------------------------------
    public function logout(): void {
        $this->authService->deconnecter();
        header('Location: ?controller=auth&action=login');
        exit;
    }

    // ----------------------------------------------------------------
    // Redirection selon le rôle
    // ----------------------------------------------------------------
    private function redirigerSelonRole(string $role): void {
        $destinations = [
            'admin'      => '?controller=admin&action=dashboard',
            'etudiant'   => '?controller=etudiant&action=dashboard',
            'professeur' => '?controller=professeur&action=dashboard',
        ];

        $url = $destinations[$role] ?? '?controller=auth&action=login';
        header('Location: ' . $url);
        exit;
    }
}
