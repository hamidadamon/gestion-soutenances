<?php
// controllers/ProfesseurController.php

class ProfesseurController {

    private ProfesseurService $service;

    public function __construct() {
        $this->service = new ProfesseurService();
    }

    // ----------------------------------------------------------------
    // Dashboard professeur
    // ----------------------------------------------------------------
    public function dashboard(): void {
        AuthService::requireRole('professeur');
        $idProfesseur = $_SESSION['id_utilisateur'];
        $memoires     = Memoire::findEnAttenteParProfesseur($idProfesseur);
        require_once __DIR__ . '/../views/professeur/dashboard.php';
    }

    // ----------------------------------------------------------------
    // Valider un mémoire (POST)
    // ----------------------------------------------------------------
    public function valider(): void {
        AuthService::requireRole('professeur');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?controller=professeur&action=dashboard');
            exit;
        }

        $idProfesseur = $_SESSION['id_utilisateur'];
        $idMemoire    = (int) ($_POST['id_memoire'] ?? 0);

        $resultat = $this->service->valider($idProfesseur, $idMemoire);

        $memoires = Memoire::findEnAttenteParProfesseur($idProfesseur);

        if ($resultat['success']) {
            $succes = $resultat['message'];
        } else {
            $erreur = $resultat['message'];
        }

        require_once __DIR__ . '/../views/professeur/dashboard.php';
    }

    // ----------------------------------------------------------------
    // Refuser un mémoire (POST)
    // ----------------------------------------------------------------
    public function refuser(): void {
        AuthService::requireRole('professeur');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?controller=professeur&action=dashboard');
            exit;
        }

        $idProfesseur = $_SESSION['id_utilisateur'];
        $idMemoire    = (int) ($_POST['id_memoire'] ?? 0);
        $avis         = trim($_POST['avis_refus'] ?? '');

        $resultat = $this->service->refuser($idProfesseur, $idMemoire, $avis);

        $memoires = Memoire::findEnAttenteParProfesseur($idProfesseur);

        if ($resultat['success']) {
            $succes = $resultat['message'];
        } else {
            $erreur = $resultat['message'];
        }

        require_once __DIR__ . '/../views/professeur/dashboard.php';
    }
}
