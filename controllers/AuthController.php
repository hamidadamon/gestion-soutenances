<?php
// controllers/AuthController.php

class AuthController {

    private AuthService $authService;

    public function __construct() {
        $this->authService = new AuthService();
    }

    public function showLogin(): void {
        if (AuthService::estConnecte()) {
            $this->redirigerSelonRole($_SESSION['role']);
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?controller=auth&action=login');
            exit;
        }

        $email      = trim($_POST['email']        ?? '');
        $motDePasse = trim($_POST['mot_de_passe'] ?? '');
        $resultat   = $this->authService->connecter($email, $motDePasse);

        if ($resultat['success']) {
            $this->redirigerSelonRole($resultat['role']);
        } else {
            $erreur = $resultat['message'];
            require_once __DIR__ . '/../views/auth/login.php';
        }
    }

    public function logout(): void {
        $this->authService->deconnecter();
        header('Location: ?controller=auth&action=login');
        exit;
    }

    // ── Afficher formulaire inscription
    public function showRegister(): void {
        if (AuthService::estConnecte()) {
            $this->redirigerSelonRole($_SESSION['role']);
        }
        $erreur = ''; $succes = '';
        require_once __DIR__ . '/../views/auth/register.php';
    }

    // ── Traiter inscription (POST)
    public function doRegister(): void {
        $erreur = ''; $succes = '';

        $nom        = trim($_POST['nom']          ?? '');
        $prenom     = trim($_POST['prenom']        ?? '');
        $email      = trim($_POST['email']         ?? '');
        $motDePasse = trim($_POST['mot_de_passe']  ?? '');

        if (!$nom || !$prenom || !$email || !$motDePasse) {
            $erreur = 'Tous les champs sont obligatoires.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur = 'Adresse email invalide.';
        } elseif (strlen($motDePasse) < 8) {
            $erreur = 'Le mot de passe doit contenir au moins 8 caractères.';
        } else {
            $pdo = Database::getInstance();
            // Vérifier email unique
            $stmt = $pdo->prepare("SELECT id_utilisateur FROM utilisateur WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $erreur = 'Cette adresse email est déjà utilisée.';
            } else {
                $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
                $pdo->prepare("
                    INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role, statut)
                    VALUES (?, ?, ?, ?, 'consultant', 'en_attente')
                ")->execute([$nom, $prenom, $email, $hash]);
                $succes = 'Votre demande a été envoyée. Un administrateur validera votre compte prochainement.';
            }
        }

        require_once __DIR__ . '/../views/auth/register.php';
    }

    private function redirigerSelonRole(string $role): void {
        $destinations = [
            'admin'      => '?controller=admin&action=dashboard',
            'etudiant'   => '?controller=etudiant&action=dashboard',
            'professeur' => '?controller=professeur&action=dashboard',
            'consultant' => '?controller=memoire&action=liste',
        ];
        $url = $destinations[$role] ?? '?controller=auth&action=login';
        header('Location: ' . $url);
        exit;
    }
}