<?php
// controllers/UtilisateurController.php

class UtilisateurController {

    private UtilisateurService $service;

    public function __construct() {
        $this->service = new UtilisateurService();
    }

    // ----------------------------------------------------------------
    // Dashboard admin
    // ----------------------------------------------------------------
    public function dashboard(): void {
        AuthService::requireRole('admin');
        $etudiants   = Etudiant::findAll();
        $professeurs = Professeur::findAll();
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    // ----------------------------------------------------------------
    // Afficher formulaire création compte
    // ----------------------------------------------------------------
    public function showCreerCompte(): void {
        AuthService::requireRole('admin');
        $filieres = Filiere::findAll();
        $centres  = Centre::findAll();
        require_once __DIR__ . '/../views/admin/creer_compte.php';
    }

    // ----------------------------------------------------------------
    // Traiter création compte (POST)
    // ----------------------------------------------------------------
    public function creerCompte(): void {
        AuthService::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?controller=admin&action=creerCompte');
            exit;
        }

        $resultat = $this->service->creerCompte($_POST);
        $filieres = Filiere::findAll();
        $centres  = Centre::findAll();

        if ($resultat['success']) {
            $succes = $resultat['message'];
        } else {
            $erreur = $resultat['message'];
        }

        require_once __DIR__ . '/../views/admin/creer_compte.php';
    }

    // ----------------------------------------------------------------
    // Afficher formulaire import CSV
    // ----------------------------------------------------------------
    public function showImportCsv(): void {
        AuthService::requireRole('admin');
        require_once __DIR__ . '/../views/admin/import_csv.php';
    }

    // ----------------------------------------------------------------
    // Traiter import CSV (POST)
    // ----------------------------------------------------------------
    public function importCsv(): void {
        AuthService::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?controller=admin&action=importCsv');
            exit;
        }

        // Vérifier que le fichier a bien été uploadé
        if (!isset($_FILES['fichier_csv']) || $_FILES['fichier_csv']['error'] !== UPLOAD_ERR_OK) {
            $erreur = 'Veuillez sélectionner un fichier CSV valide.';
            require_once __DIR__ . '/../views/admin/import_csv.php';
            return;
        }

        $fichier = $_FILES['fichier_csv'];

        // Vérifier l'extension
        $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
        if ($extension !== 'csv') {
            $erreur = 'Seuls les fichiers .csv sont acceptés.';
            require_once __DIR__ . '/../views/admin/import_csv.php';
            return;
        }

        // Déplacer le fichier temporaire
        $cheminTemp = sys_get_temp_dir() . '/' . uniqid('import_') . '.csv';
        move_uploaded_file($fichier['tmp_name'], $cheminTemp);

        // Lancer l'import
        $resultats = $this->service->importerCsv($cheminTemp);

        // Supprimer le fichier temporaire
        unlink($cheminTemp);

        require_once __DIR__ . '/../views/admin/import_csv.php';
    }
}
