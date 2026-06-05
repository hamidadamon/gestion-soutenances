<?php
// services/AuthService.php

class AuthService {

    // ----------------------------------------------------------------
    // Connecter un utilisateur
    // Retourne un tableau ['success' => bool, 'message' => string]
    // ----------------------------------------------------------------
    public function connecter(string $email, string $motDePasse): array {
        // 1. Validation des champs
        if (empty(trim($email)) || empty(trim($motDePasse))) {
            return [
                'success' => false,
                'message' => 'Veuillez remplir tous les champs.'
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Adresse email invalide.'
            ];
        }

        // 2. Chercher l'utilisateur en base
        $utilisateur = Utilisateur::findByEmail($email);

        if ($utilisateur === null) {
            return [
                'success' => false,
                'message' => 'Email ou mot de passe incorrect.'
            ];
        }

        // 3. Vérifier le mot de passe
        if (!$utilisateur->verifierMotDePasse($motDePasse)) {
            return [
                'success' => false,
                'message' => 'Email ou mot de passe incorrect.'
            ];
        }

	// 3b. Vérifier le statut du compte
	if ($utilisateur->statut === 'en_attente') {
    		return ['success' => false, 'message' => 'Votre compte est en attente de validation par un administrateur.'];
	}
	if ($utilisateur->statut === 'rejete') {
    		return ['success' => false, 'message' => 'Votre demande d\'inscription a été rejetée.'];
	}

        // 4. Créer la session
        $_SESSION['id_utilisateur'] = $utilisateur->id_utilisateur;
        $_SESSION['nom']            = $utilisateur->nom . ' ' . $utilisateur->prenom;
        $_SESSION['role']           = $utilisateur->role;

        return [
            'success' => true,
            'role'    => $utilisateur->role,
            'message' => 'Connexion réussie.'
        ];
    }

    // ----------------------------------------------------------------
    // Déconnecter l'utilisateur
    // ----------------------------------------------------------------
    public function deconnecter(): void {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }

        session_destroy();
    }

    // ----------------------------------------------------------------
    // Vérifier si l'utilisateur est connecté
    // ----------------------------------------------------------------
    public static function estConnecte(): bool {
        return isset($_SESSION['id_utilisateur']);
    }

    // ----------------------------------------------------------------
    // Vérifier le rôle de l'utilisateur connecté
    // ----------------------------------------------------------------
    public static function verifierRole(string ...$roles): bool {
        if (!self::estConnecte()) return false;
        return in_array($_SESSION['role'], $roles);
    }

    // ----------------------------------------------------------------
    // Rediriger si non connecté
    // ----------------------------------------------------------------
    public static function requireConnexion(): void {
        if (!self::estConnecte()) {
            header('Location: ?controller=auth&action=login');
            exit;
        }
    }

    // ----------------------------------------------------------------
    // Rediriger si rôle non autorisé
    // ----------------------------------------------------------------
    public static function requireRole(string ...$roles): void {
        self::requireConnexion();
        if (!self::verifierRole(...$roles)) {
            http_response_code(403);
            die('<h2>Accès refusé — vous n\'avez pas les droits nécessaires.</h2>');
        }
    }
}
