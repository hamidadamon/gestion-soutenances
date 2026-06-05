<?php
// controllers/UtilisateurController.php

class UtilisateurController {
    private UtilisateurService $service;
    private PDO $pdo;

    public function __construct() {
        $this->service = new UtilisateurService();
        $this->pdo     = Database::getInstance();
    }

    public function dashboard(): void {
        AuthService::requireRole('admin');
        $etudiants   = Etudiant::findAll();
        $professeurs = Professeur::findAll();
        // Compter inscriptions en attente
        $nbEnAttente = (int) $this->pdo->query(
            "SELECT COUNT(*) FROM utilisateur WHERE statut = 'en_attente'"
        )->fetchColumn();
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    public function showCreerCompte(): void {
        AuthService::requireRole('admin');
        $filieres = Filiere::findAll();
        $centres  = Centre::findAll();
        require_once __DIR__ . '/../views/admin/creer_compte.php';
    }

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

    public function showImportCsv(): void {
        AuthService::requireRole('admin');
        require_once __DIR__ . '/../views/admin/import_csv.php';
    }

    public function importCsv(): void {
        AuthService::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?controller=admin&action=importCsv');
            exit;
        }
        if (!isset($_FILES['fichier_csv']) || $_FILES['fichier_csv']['error'] !== UPLOAD_ERR_OK) {
            $erreur = 'Veuillez sélectionner un fichier CSV valide.';
            require_once __DIR__ . '/../views/admin/import_csv.php';
            return;
        }
        $fichier   = $_FILES['fichier_csv'];
        $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
        if ($extension !== 'csv') {
            $erreur = 'Seuls les fichiers .csv sont acceptés.';
            require_once __DIR__ . '/../views/admin/import_csv.php';
            return;
        }
        $cheminTemp = sys_get_temp_dir() . '/' . uniqid('import_') . '.csv';
        move_uploaded_file($fichier['tmp_name'], $cheminTemp);
        $resultats = $this->service->importerCsv($cheminTemp);
        unlink($cheminTemp);
        require_once __DIR__ . '/../views/admin/import_csv.php';
    }

    // ── Afficher formulaire upload ancien mémoire
    public function showUploadMemoire(): void {
        AuthService::requireRole('admin');
        $etudiants  = $this->pdo->query(
            "SELECT u.id_utilisateur, u.nom, u.prenom FROM utilisateur u
             JOIN etudiant e ON e.id_etudiant = u.id_utilisateur
             ORDER BY u.nom"
        )->fetchAll();
        $professeurs = $this->pdo->query(
            "SELECT u.id_utilisateur, u.nom, u.prenom FROM utilisateur u
             JOIN professeur p ON p.id_professeur = u.id_utilisateur
             ORDER BY u.nom"
        )->fetchAll();
        $erreur = ''; $succes = '';
        require_once __DIR__ . '/../views/admin/upload_memoire.php';
    }

    // ── Traiter upload ancien mémoire
    public function doUploadMemoire(): void {
        AuthService::requireRole('admin');

        $etudiants  = $this->pdo->query(
            "SELECT u.id_utilisateur, u.nom, u.prenom FROM utilisateur u
             JOIN etudiant e ON e.id_etudiant = u.id_utilisateur ORDER BY u.nom"
        )->fetchAll();
        $professeurs = $this->pdo->query(
            "SELECT u.id_utilisateur, u.nom, u.prenom FROM utilisateur u
             JOIN professeur p ON p.id_professeur = u.id_utilisateur ORDER BY u.nom"
        )->fetchAll();

        $titre      = trim($_POST['titre']      ?? '');
        $resume     = trim($_POST['resume']     ?? '');
        $annee      = (int) ($_POST['annee']    ?? date('Y'));
        $idEtudiant = (int) ($_POST['id_etudiant']  ?? 0) ?: null;
        $idPresident= (int) ($_POST['id_president'] ?? 0) ?: null;
        $auteurNom  = trim($_POST['auteur_nom'] ?? '');
        $juryNom    = trim($_POST['jury_nom']   ?? '');

        if (!$titre || !$resume) {
            $erreur = 'Titre et résumé sont obligatoires.';
            require_once __DIR__ . '/../views/admin/upload_memoire.php';
            return;
        }
        if (!$idEtudiant && !$auteurNom) {
            $erreur = 'Sélectionnez un étudiant ou saisissez le nom de l\'auteur.';
            require_once __DIR__ . '/../views/admin/upload_memoire.php';
            return;
        }
        if (!isset($_FILES['fichier_pdf']) || $_FILES['fichier_pdf']['error'] !== UPLOAD_ERR_OK) {
            $erreur = 'Le fichier PDF est obligatoire.';
            require_once __DIR__ . '/../views/admin/upload_memoire.php';
            return;
        }

        // Upload PDF
        $uploadDir = __DIR__ . '/../uploads/memoires/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $nomFichier = 'archive_' . time() . '_' . uniqid() . '.pdf';
        move_uploaded_file($_FILES['fichier_pdf']['tmp_name'], $uploadDir . $nomFichier);

        $ok = Memoire::insertArchive([
            'titre'       => $titre,
            'resume'      => $resume,
            'fichier_pdf' => $nomFichier,
            'annee'       => $annee,
            'id_etudiant' => $idEtudiant,
            'auteur_nom'  => $idEtudiant ? null : $auteurNom,
            'jury_nom'    => $idPresident ? null : $juryNom,
        ]);

        if ($ok && $idPresident) {
            $idMemoire = (int) $this->pdo->lastInsertId();
            $this->pdo->prepare(
                "INSERT IGNORE INTO participer_jury (id_professeur, id_memoire, role_jury)
                 VALUES (?, ?, 'president')"
            )->execute([$idPresident, $idMemoire]);
        }

        $succes = $ok ? 'Mémoire uploadé et mis en ligne avec succès !' : 'Erreur lors de l\'upload.';
        require_once __DIR__ . '/../views/admin/upload_memoire.php';
    }

    // ── Liste inscriptions en attente
    public function inscriptions(): void {
        AuthService::requireRole('admin');
        $inscriptions = $this->pdo->query(
            "SELECT * FROM utilisateur WHERE statut = 'en_attente' ORDER BY id_utilisateur DESC"
        )->fetchAll();
        $succes = '';
        require_once __DIR__ . '/../views/admin/inscriptions.php';
    }

    // ── Valider une inscription
    public function validerInscription(): void {
        AuthService::requireRole('admin');
        $id = (int) ($_POST['id_utilisateur'] ?? 0);
        if ($id) {
            $this->pdo->prepare(
                "UPDATE utilisateur SET statut = 'actif' WHERE id_utilisateur = ?"
            )->execute([$id]);
        }
        header('Location: ?controller=admin&action=inscriptions');
        exit;
    }

    // ── Rejeter une inscription
    public function rejeterInscription(): void {
        AuthService::requireRole('admin');
        $id = (int) ($_POST['id_utilisateur'] ?? 0);
        if ($id) {
            $this->pdo->prepare(
                "UPDATE utilisateur SET statut = 'rejete' WHERE id_utilisateur = ?"
            )->execute([$id]);
        }
        header('Location: ?controller=admin&action=inscriptions');
        exit;
    }

    public function toggleValider(): void {
    	AuthService::requireRole('admin');
    	$id = (int) ($_POST['id_professeur'] ?? 0);
    	if ($id) {
            $this->pdo->prepare("
                UPDATE professeur 
                SET peut_valider = NOT peut_valider 
                WHERE id_professeur = ?
            ")->execute([$id]);
    }
    header('Location: ?controller=admin&action=dashboard');
    exit;
}
}