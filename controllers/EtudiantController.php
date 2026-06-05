<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../entities/Utilisateur.php';
require_once __DIR__ . '/../entities/Memoire.php';
require_once __DIR__ . '/../entities/Etudiant.php';
require_once __DIR__ . '/../services/EtudiantService.php';
require_once __DIR__ . '/../services/AuthService.php';

class EtudiantController {

    private PDO $pdo;
    private EtudiantService $etudiantService;

    public function __construct() {
        $this->pdo = Database::getInstance();
        $this->etudiantService = new EtudiantService($this->pdo);
    }

    /* ─────────────────────────────────────────
       DASHBOARD
    ───────────────────────────────────────── */
    public function dashboard(): void {
        AuthService::requireRole('etudiant');

        $userId   = $_SESSION['id_utilisateur'];
        $etudiant = Etudiant::findById($userId);
        $memoire  = null;

        if ($etudiant) {
            $memoire = Memoire::findByEtudiant($etudiant->id_etudiant);
        }

	$_SESSION['statut_memoire'] = $memoire ? $memoire->statut_validation : null;
        require __DIR__ . '/../views/etudiant/dashboard.php';
    }

    /* ─────────────────────────────────────────
       SOUMETTRE MÉMOIRE (GET)
    ───────────────────────────────────────── */
    public function showSoumettre(): void {
        AuthService::requireRole('etudiant');

        $userId   = $_SESSION['id_utilisateur'];
        $etudiant = Etudiant::findById($userId);

        $memoire = $etudiant ? Memoire::findByEtudiant($etudiant->id_etudiant) : null;
        if ($memoire && $memoire->statut_validation === 'accepte') {
            $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Votre mémoire est déjà validé et en ligne.'];
            header('Location: ?controller=etudiant&action=dashboard');
            exit;
        }

        $professeurs = $this->pdo->query(
            "SELECT p.id_professeur, u.nom, u.prenom FROM professeur p
             JOIN utilisateur u ON u.id_utilisateur = p.id_professeur
             WHERE p.peut_valider = TRUE ORDER BY u.nom"
        )->fetchAll(PDO::FETCH_ASSOC);

        $error = null;
        require __DIR__ . '/../views/etudiant/soumettre_memoire.php';
    }

    /* ─────────────────────────────────────────
       SOUMETTRE MÉMOIRE (POST)
    ───────────────────────────────────────── */
    public function soumettre(): void {
        AuthService::requireRole('etudiant');

        $userId   = $_SESSION['id_utilisateur'];
        $etudiant = Etudiant::findById($userId);

        if (!$etudiant) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Profil étudiant introuvable.'];
            header('Location: ?controller=etudiant&action=dashboard');
            exit;
        }

        $titre        = trim($_POST['titre']           ?? '');
        $resume       = trim($_POST['resume']          ?? '');
        $annee        = intval($_POST['annee']         ?? date('Y'));
        $idProfesseur = intval($_POST['id_professeur'] ?? 0);

        if (!$titre || !$resume || !$idProfesseur) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Tous les champs sont obligatoires.'];
            header('Location: ?controller=etudiant&action=soumettreForm');
            exit;
        }

        if (empty($_FILES['fichier_pdf']) || $_FILES['fichier_pdf']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Le fichier PDF est requis.'];
            header('Location: ?controller=etudiant&action=soumettreForm');
            exit;
        }

        try {
            $result = $this->etudiantService->soumettreMemoire(
                $etudiant->id_etudiant,
                $idProfesseur,
                $titre,
                $resume,
                $annee,
                $_FILES['fichier_pdf']
            );

            if ($result['success']) {
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Mémoire soumis avec succès. En attente de validation.'];
                header('Location: ?controller=etudiant&action=statut');
            } else {
                $_SESSION['flash'] = ['type' => 'danger', 'msg' => $result['message']];
                header('Location: ?controller=etudiant&action=soumettreForm');
            }
        } catch (Exception $e) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Erreur : ' . $e->getMessage()];
            header('Location: ?controller=etudiant&action=soumettreForm');
        }
        exit;
    }

    /* ─────────────────────────────────────────
       MODIFIER MÉMOIRE (GET)
    ───────────────────────────────────────── */
    public function showModifier(): void {
        AuthService::requireRole('etudiant');

        $userId   = $_SESSION['id_utilisateur'];
        $etudiant = Etudiant::findById($userId);
        $memoire  = $etudiant ? Memoire::findByEtudiant($etudiant->id_etudiant) : null;

        if (!$memoire || $memoire->statut_validation === 'accepte') {
            $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Aucun mémoire modifiable.'];
            header('Location: ?controller=etudiant&action=dashboard');
            exit;
        }

        $professeurs = $this->pdo->query(
            "SELECT p.id_professeur, u.nom, u.prenom FROM professeur p
             JOIN utilisateur u ON u.id_utilisateur = p.id_professeur
             WHERE p.peut_valider = TRUE ORDER BY u.nom"
        )->fetchAll(PDO::FETCH_ASSOC);

        $presidentStmt = $this->pdo->prepare(
            "SELECT id_professeur FROM participer_jury WHERE id_memoire=? AND role_jury='president'"
        );
        $presidentStmt->execute([$memoire->id_memoire]);
        $president = $presidentStmt->fetchColumn();

        require __DIR__ . '/../views/etudiant/modifier_memoire.php';
    }

    /* ─────────────────────────────────────────
       MODIFIER MÉMOIRE (POST)
    ───────────────────────────────────────── */
    public function modifier(): void {
        AuthService::requireRole('etudiant');

        $userId   = $_SESSION['id_utilisateur'];
        $etudiant = Etudiant::findById($userId);
        $memoire  = $etudiant ? Memoire::findByEtudiant($etudiant->id_etudiant) : null;

        if (!$memoire || $memoire->statut_validation === 'accepte') {
            header('Location: ?controller=etudiant&action=dashboard');
            exit;
        }

        $titre        = trim($_POST['titre']           ?? '');
        $resume       = trim($_POST['resume']          ?? '');
        $annee        = intval($_POST['annee']         ?? date('Y'));
        $idProfesseur = intval($_POST['id_professeur'] ?? 0);

        try {
            $result = $this->etudiantService->modifierMemoire(
                $memoire->id_memoire,
                $idProfesseur,
                $titre,
                $resume,
                $annee,
                $_FILES['fichier_pdf'] ?? null
            );

            if ($result['success']) {
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Mémoire mis à jour et resoumis.'];
                header('Location: ?controller=etudiant&action=statut');
            } else {
                $_SESSION['flash'] = ['type' => 'danger', 'msg' => $result['message']];
                header('Location: ?controller=etudiant&action=modifierForm');
            }
        } catch (Exception $e) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Erreur : ' . $e->getMessage()];
            header('Location: ?controller=etudiant&action=modifierForm');
        }
        exit;
    }

    /* ─────────────────────────────────────────
       STATUT MÉMOIRE
    ───────────────────────────────────────── */
    public function consulterStatut(): void {
        AuthService::requireRole('etudiant');

        $userId   = $_SESSION['id_utilisateur'];
        $etudiant = Etudiant::findById($userId);
        $memoire  = $etudiant ? Memoire::findByEtudiant($etudiant->id_etudiant) : null;

        require __DIR__ . '/../views/etudiant/statut_memoire.php';
    }
}
