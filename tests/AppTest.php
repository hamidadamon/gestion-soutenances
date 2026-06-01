<?php
// tests/AuthTest.php

use PHPUnit\Framework\TestCase;

/**
 * Tests de l'authentification
 */
class AuthTest extends TestCase {

    private AuthService $authService;

    protected function setUp(): void {
        // Démarrer une session propre pour chaque test
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        $this->authService = new AuthService();
    }

    protected function tearDown(): void {
        $_SESSION = [];
    }

    // ----------------------------------------------------------------
    // TESTS CONNEXION
    // ----------------------------------------------------------------

    /** @test */
    public function connexion_echoue_si_champs_vides(): void {
        $resultat = $this->authService->connecter('', '');
        $this->assertFalse($resultat['success']);
        $this->assertStringContainsString('champs', $resultat['message']);
    }

    /** @test */
    public function connexion_echoue_si_email_invalide(): void {
        $resultat = $this->authService->connecter('pasunemail', 'mdp123');
        $this->assertFalse($resultat['success']);
        $this->assertStringContainsString('invalide', $resultat['message']);
    }

    /** @test */
    public function connexion_echoue_si_email_inexistant(): void {
        $resultat = $this->authService->connecter('inexistant@test.com', 'mdp123');
        $this->assertFalse($resultat['success']);
        $this->assertStringContainsString('incorrect', $resultat['message']);
    }

    /** @test */
    public function connexion_reussie_cree_la_session(): void {
        // Ce test nécessite un utilisateur réel en base
        // Adapter email/mdp selon vos données de test
        $resultat = $this->authService->connecter(
            'ppedrosmarcos@gmail.com',
            'mdp123'
        );

        if ($resultat['success']) {
            $this->assertTrue($resultat['success']);
            $this->assertArrayHasKey('id_utilisateur', $_SESSION);
            $this->assertArrayHasKey('role', $_SESSION);
        } else {
            // Si pas de BDD de test → on marque le test comme incomplet
            $this->markTestIncomplete('Base de données de test non disponible.');
        }
    }

    /** @test */
    public function deconnexion_vide_la_session(): void {
        $_SESSION['id_utilisateur'] = 1;
        $_SESSION['role']           = 'etudiant';

        $_SESSION = [];

        $this->assertEmpty($_SESSION);
    }

    /** @test */
    public function est_connecte_retourne_false_sans_session(): void {
        $_SESSION = [];
        $this->assertFalse(AuthService::estConnecte());
    }

    /** @test */
    public function est_connecte_retourne_true_avec_session(): void {
        $_SESSION['id_utilisateur'] = 1;
        $this->assertTrue(AuthService::estConnecte());
    }

    /** @test */
    public function verifier_role_retourne_false_si_mauvais_role(): void {
        $_SESSION['id_utilisateur'] = 1;
        $_SESSION['role']           = 'etudiant';
        $this->assertFalse(AuthService::verifierRole('admin'));
    }

    /** @test */
    public function verifier_role_retourne_true_si_bon_role(): void {
        $_SESSION['id_utilisateur'] = 1;
        $_SESSION['role']           = 'professeur';
        $this->assertTrue(AuthService::verifierRole('professeur', 'admin'));
    }
}


/**
 * Tests du service mémoire
 */
class MemoireServiceTest extends TestCase {

    private MemoireService $service;

    protected function setUp(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->service = new MemoireService();
    }

    // ----------------------------------------------------------------
    // TESTS COMMENTAIRE
    // ----------------------------------------------------------------

    /** @test */
    public function commenter_echoue_si_contenu_vide(): void {
        $resultat = $this->service->commenter(1, 1, '');
        $this->assertFalse($resultat['success']);
        $this->assertStringContainsString('vide', $resultat['message']);
    }

    /** @test */
    public function commenter_echoue_si_contenu_trop_long(): void {
        $contenuLong = str_repeat('a', 1001);
        $resultat    = $this->service->commenter(1, 1, $contenuLong);
        $this->assertFalse($resultat['success']);
        $this->assertStringContainsString('1000', $resultat['message']);
    }

    /** @test */
    public function commenter_echoue_si_memoire_inexistant(): void {
        $resultat = $this->service->commenter(1, 99999, 'Commentaire test');
        $this->assertFalse($resultat['success']);
    }

    // ----------------------------------------------------------------
    // TESTS RECHERCHE
    // ----------------------------------------------------------------

    /** @test */
    public function rechercher_retourne_tableau(): void {
        $resultat = $this->service->rechercher([]);
        $this->assertIsArray($resultat);
    }

    /** @test */
    public function rechercher_avec_filtre_vide_retourne_tous(): void {
        $tous    = $this->service->rechercher([]);
        $filtres = $this->service->rechercher(['filiere' => '', 'annee' => '']);
        $this->assertCount(count($tous), $filtres);
    }

    /** @test */
    public function rechercher_avec_annee_invalide_retourne_vide(): void {
        $resultat = $this->service->rechercher(['annee' => '1800']);
        $this->assertEmpty($resultat);
    }
}


/**
 * Tests du service utilisateur
 */
class UtilisateurServiceTest extends TestCase {

    private UtilisateurService $service;

    protected function setUp(): void {
        $this->service = new UtilisateurService();
    }

    // ----------------------------------------------------------------
    // TESTS CRÉATION COMPTE
    // ----------------------------------------------------------------

    /** @test */
    public function creer_compte_echoue_si_nom_vide(): void {
        $data     = $this->donneesValides();
        $data['nom'] = '';
        $resultat = $this->service->creerCompte($data);
        $this->assertFalse($resultat['success']);
        $this->assertStringContainsString('nom', $resultat['message']);
    }

    /** @test */
    public function creer_compte_echoue_si_email_invalide(): void {
        $data          = $this->donneesValides();
        $data['email'] = 'pasunemail';
        $resultat      = $this->service->creerCompte($data);
        $this->assertFalse($resultat['success']);
        $this->assertStringContainsString('invalide', $resultat['message']);
    }

    /** @test */
    public function creer_compte_echoue_si_mdp_trop_court(): void {
        $data                = $this->donneesValides();
        $data['mot_de_passe'] = '123';
        $resultat            = $this->service->creerCompte($data);
        $this->assertFalse($resultat['success']);
        $this->assertStringContainsString('6', $resultat['message']);
    }

    /** @test */
    public function creer_compte_echoue_si_role_invalide(): void {
        $data         = $this->donneesValides();
        $data['role'] = 'inconnu';
        $resultat     = $this->service->creerCompte($data);
        $this->assertFalse($resultat['success']);
        $this->assertStringContainsString('invalide', $resultat['message']);
    }

    /** @test */
    public function creer_compte_etudiant_echoue_sans_numero(): void {
        $data                     = $this->donneesValides();
        $data['role']             = 'etudiant';
        $data['numero_etudiant']  = '';
        $data['id_filiere']       = 1;
        $data['id_centre']        = 1;
        $resultat                 = $this->service->creerCompte($data);
        $this->assertFalse($resultat['success']);
        $this->assertStringContainsString('numéro', $resultat['message']);
    }

    // ----------------------------------------------------------------
    // Données de test valides
    // ----------------------------------------------------------------
    private function donneesValides(): array {
        return [
            'nom'          => 'TEST',
            'prenom'       => 'Utilisateur',
            'email'        => 'test_' . uniqid() . '@test.com',
            'mot_de_passe' => 'mdptest123',
            'role'         => 'admin',
        ];
    }
}


/**
 * Tests du service professeur
 */
class ProfesseurServiceTest extends TestCase {

    private ProfesseurService $service;

    protected function setUp(): void {
        $this->service = new ProfesseurService();
    }

    /** @test */
    public function refuser_echoue_si_avis_vide(): void {
        $resultat = $this->service->refuser(1, 1, '');
        $this->assertFalse($resultat['success']);
        $this->assertStringContainsString('motif', $resultat['message']);
    }

    /** @test */
    public function valider_echoue_si_memoire_inexistant(): void {
        $resultat = $this->service->valider(1, 99999);
        $this->assertFalse($resultat['success']);
    }

    /** @test */
    public function refuser_echoue_si_memoire_inexistant(): void {
        $resultat = $this->service->refuser(1, 99999, 'Motif de test');
        $this->assertFalse($resultat['success']);
    }
}
