<?php
// controllers/MemoireController.php
require_once __DIR__ . '/../entities/LikeEtCommentaire.php';

class MemoireController {

    private MemoireService $service;

    public function __construct() {
        $this->service = new MemoireService();
    }

    // ----------------------------------------------------------------
    // Liste des mémoires avec recherche et filtres
    // ----------------------------------------------------------------
    public function liste(): void {
        AuthService::requireConnexion();

        $filtres = [
            'filiere'    => $_GET['filiere']    ?? '',
            'centre'     => $_GET['centre']     ?? '',
            'annee'      => $_GET['annee']      ?? '',
            'professeur' => $_GET['professeur'] ?? '',
            'recherche'  => $_GET['recherche']  ?? '',
        ];

        $memoires    = $this->service->rechercher($filtres);
        $filieres    = Filiere::findAll();
        $centres     = Centre::findAll();
        $professeurs = Professeur::findAll();

        require_once __DIR__ . '/../views/memoire/liste.php';
    }

    // ----------------------------------------------------------------
    // Détail d'un mémoire
    // ----------------------------------------------------------------
    public function detail(): void {
        AuthService::requireConnexion();

        $idMemoire   = (int) ($_GET['id'] ?? 0);
        $memoire     = Memoire::findById($idMemoire);

        if ($memoire === null || $memoire->statut_validation !== 'accepte') {
            http_response_code(404);
            die('<h2>Mémoire introuvable ou non publié.</h2>');
        }

        $idUtilisateur = $_SESSION['id_utilisateur'];
        $commentaires  = Commentaire::findByMemoire($idMemoire);
        $nbLikes       = Like::compter($idMemoire);
        $dejaLike      = Like::existe($idUtilisateur, $idMemoire);
        $erreur        = $_SESSION['erreur'] ?? null;
        $succes        = $_SESSION['succes'] ?? null;

        unset($_SESSION['erreur'], $_SESSION['succes']);

        require_once __DIR__ . '/../views/memoire/detail.php';
    }

    // ----------------------------------------------------------------
    // Toggle like (POST)
    // ----------------------------------------------------------------
    public function like(): void {
        AuthService::requireConnexion();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?controller=memoire&action=liste');
            exit;
        }

        $idUtilisateur = $_SESSION['id_utilisateur'];
        $idMemoire     = (int) ($_POST['id_memoire'] ?? 0);

        $resultat = $this->service->toggleLike($idUtilisateur, $idMemoire);

        // Réponse JSON si requête AJAX
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            header('Content-Type: application/json');
            echo json_encode($resultat);
            exit;
        }

        // Sinon redirection normale
        header('Location: ?controller=memoire&action=detail&id=' . $idMemoire);
        exit;
    }

    // ----------------------------------------------------------------
    // Ajouter un commentaire (POST)
    // ----------------------------------------------------------------
    public function commenter(): void {
        AuthService::requireConnexion();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?controller=memoire&action=liste');
            exit;
        }

        $idUtilisateur = $_SESSION['id_utilisateur'];
        $idMemoire     = (int) ($_POST['id_memoire'] ?? 0);
        $contenu       = $_POST['contenu'] ?? '';

        $resultat = $this->service->commenter($idUtilisateur, $idMemoire, $contenu);

        $_SESSION[$resultat['success'] ? 'succes' : 'erreur'] = $resultat['message'];

        header('Location: ?controller=memoire&action=detail&id=' . $idMemoire);
        exit;
    }

    // ----------------------------------------------------------------
    // Supprimer un commentaire (POST)
    // ----------------------------------------------------------------
    public function supprimerCommentaire(): void {
        AuthService::requireConnexion();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?controller=memoire&action=liste');
            exit;
        }

        $idUtilisateur  = $_SESSION['id_utilisateur'];
        $role           = $_SESSION['role'];
        $idCommentaire  = (int) ($_POST['id_commentaire'] ?? 0);
        $idMemoire      = (int) ($_POST['id_memoire']     ?? 0);

        $resultat = $this->service->supprimerCommentaire($idCommentaire, $idUtilisateur, $role);

        $_SESSION[$resultat['success'] ? 'succes' : 'erreur'] = $resultat['message'];

        header('Location: ?controller=memoire&action=detail&id=' . $idMemoire);
        exit;
    }
}
