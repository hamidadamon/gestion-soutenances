<?php
// index.php — Routeur principal

session_start();

// Autoload simple des classes
spl_autoload_register(function (string $class): void {
    $dirs = ['config', 'controllers', 'services', 'entities'];
    foreach ($dirs as $dir) {
        $file = __DIR__ . '/' . $dir . '/' . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once __DIR__ . '/entities/FiliereEtCentre.php';

// Récupération de la route
$action     = $_GET['action']     ?? 'login';
$controller = $_GET['controller'] ?? 'auth';

// Table de routage
$routes = [
    // Auth
    'auth' => [
        'login'       => ['AuthController',        'showLogin'],
        'doLogin'     => ['AuthController',        'login'],
        'logout'      => ['AuthController',        'logout'],
	'register'    => ['AuthController', 'showRegister'],
	'doRegister'  => ['AuthController', 'doRegister'],
    ],
    // Admin (DE / Service Tech)
    'admin' => [
        'dashboard'       => ['UtilisateurController', 'dashboard'],
        'creerCompte'     => ['UtilisateurController', 'showCreerCompte'],
        'doCreerCompte'   => ['UtilisateurController', 'creerCompte'],
        'importCsv'       => ['UtilisateurController', 'showImportCsv'],
        'doImportCsv'     => ['UtilisateurController', 'importCsv'],
	'uploadMemoire'       => ['UtilisateurController', 'showUploadMemoire'],
	'doUploadMemoire'     => ['UtilisateurController', 'doUploadMemoire'],
	'inscriptions'        => ['UtilisateurController', 'inscriptions'],
	'validerInscription'  => ['UtilisateurController', 'validerInscription'],
	'rejeterInscription'  => ['UtilisateurController', 'rejeterInscription'],
	'toggleValider' => ['UtilisateurController', 'toggleValider'],
    ],
    // Etudiant
    'etudiant' => [
        'dashboard'       => ['EtudiantController',    'dashboard'],
        'soumettreForm'   => ['EtudiantController',    'showSoumettre'],
        'doSoumettre'     => ['EtudiantController',    'soumettre'],
        'modifierForm'    => ['EtudiantController',    'showModifier'],
        'doModifier'      => ['EtudiantController',    'modifier'],
        'statut'          => ['EtudiantController',    'consulterStatut'],
    ],
    // Professeur
    'professeur' => [
        'dashboard'       => ['ProfesseurController',  'dashboard'],
        'valider'         => ['ProfesseurController',  'valider'],
        'refuser'         => ['ProfesseurController',  'refuser'],
    ],
    // Mémoire
    'memoire' => [
        'liste'           => ['MemoireController',     'liste'],
        'detail'          => ['MemoireController',     'detail'],
        'like'            => ['MemoireController',     'like'],
        'commenter'       => ['MemoireController',     'commenter'],
        'supprimerComment'=> ['MemoireController',     'supprimerCommentaire'],
    ],
];

// Résolution de la route
if (isset($routes[$controller][$action])) {
    [$class, $method] = $routes[$controller][$action];
    $ctrl = new $class();
    $ctrl->$method();
} else {
    // Route inconnue → page 404
    http_response_code(404);
    require_once __DIR__ . '/views/layouts/404.php';
}
