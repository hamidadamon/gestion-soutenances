<?php
// services/MemoireService.php

class MemoireService {

    // ----------------------------------------------------------------
    // Recherche avec filtres
    // ----------------------------------------------------------------
    public function rechercher(array $filtres): array {
        // Nettoyer les filtres vides
        $filtresNettoyes = array_filter($filtres, fn($v) => $v !== '' && $v !== null);
        return Memoire::findEnLigne($filtresNettoyes);
    }

    // ----------------------------------------------------------------
    // Toggle like (like si pas liké, unlike sinon)
    // ----------------------------------------------------------------
    public function toggleLike(int $idUtilisateur, int $idMemoire): array {
        // Vérifier que le mémoire est bien en ligne
        $memoire = Memoire::findById($idMemoire);
        if ($memoire === null || $memoire->statut_validation !== 'accepte') {
            return ['success' => false, 'message' => 'Mémoire introuvable.'];
        }

        if (Like::existe($idUtilisateur, $idMemoire)) {
            Like::supprimer($idUtilisateur, $idMemoire);
            $action = 'unlike';
        } else {
            Like::ajouter($idUtilisateur, $idMemoire);
            $action = 'like';
        }

        return [
            'success' => true,
            'action'  => $action,
            'total'   => Like::compter($idMemoire),
        ];
    }

    // ----------------------------------------------------------------
    // Ajouter un commentaire
    // ----------------------------------------------------------------
    public function commenter(int $idUtilisateur, int $idMemoire, string $contenu): array {
        // Vérifier que le mémoire est en ligne
        $memoire = Memoire::findById($idMemoire);
        if ($memoire === null || $memoire->statut_validation !== 'accepte') {
            return ['success' => false, 'message' => 'Mémoire introuvable.'];
        }

        // Valider le contenu
        $contenu = trim($contenu);
        if (empty($contenu)) {
            return ['success' => false, 'message' => 'Le commentaire ne peut pas être vide.'];
        }
        if (strlen($contenu) > 1000) {
            return ['success' => false, 'message' => 'Le commentaire ne peut pas dépasser 1000 caractères.'];
        }

        $commentaire                = new Commentaire();
        $commentaire->id_utilisateur = $idUtilisateur;
        $commentaire->id_memoire    = $idMemoire;
        $commentaire->contenu       = $contenu;

        if (!$commentaire->insert()) {
            return ['success' => false, 'message' => 'Erreur lors de l\'ajout du commentaire.'];
        }

        return ['success' => true, 'message' => 'Commentaire ajouté.'];
    }

    // ----------------------------------------------------------------
    // Supprimer un commentaire
    // ----------------------------------------------------------------
    public function supprimerCommentaire(int $idCommentaire, int $idUtilisateur, string $role): array {
        $result = Commentaire::supprimer($idCommentaire, $idUtilisateur, $role);
        if (!$result) {
            return ['success' => false, 'message' => 'Impossible de supprimer ce commentaire.'];
        }
        return ['success' => true, 'message' => 'Commentaire supprimé.'];
    }

    // ----------------------------------------------------------------
    // Modérer un commentaire (admin uniquement)
    // ----------------------------------------------------------------
    public function moderer(int $idCommentaire): array {
        $result = Commentaire::moderer($idCommentaire);
        if (!$result) {
            return ['success' => false, 'message' => 'Erreur lors de la modération.'];
        }
        return ['success' => true, 'message' => 'Commentaire modéré.'];
    }
}
