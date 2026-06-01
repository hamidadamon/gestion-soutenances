<?php
// services/ProfesseurService.php

class ProfesseurService {

    // ----------------------------------------------------------------
    // Valider un mémoire
    // ----------------------------------------------------------------
    public function valider(int $idProfesseur, int $idMemoire): array {
        // 1. Vérifier que le professeur peut valider
        $professeur = Professeur::findById($idProfesseur);
        if ($professeur === null || !$professeur->peut_valider) {
            return [
                'success' => false,
                'message' => 'Vous n\'êtes pas autorisé à valider ce mémoire.'
            ];
        }

        // 2. Vérifier que le mémoire existe et lui appartient
        $memoire = Memoire::findById($idMemoire);
        if ($memoire === null) {
            return ['success' => false, 'message' => 'Mémoire introuvable.'];
        }

        // 3. Vérifier que le mémoire est bien lié à ce professeur
        if (!$this->estLie($idProfesseur, $idMemoire)) {
            return [
                'success' => false,
                'message' => 'Ce mémoire ne vous est pas assigné.'
            ];
        }

        // 4. Vérifier le statut
        if ($memoire->statut_validation !== 'en_attente') {
            return [
                'success' => false,
                'message' => 'Ce mémoire n\'est pas en attente de validation.'
            ];
        }

        // 5. Valider
        if (!Memoire::valider($idMemoire)) {
            return ['success' => false, 'message' => 'Erreur lors de la validation.'];
        }

        return ['success' => true, 'message' => 'Mémoire validé et mis en ligne avec succès.'];
    }

    // ----------------------------------------------------------------
    // Refuser un mémoire
    // ----------------------------------------------------------------
    public function refuser(int $idProfesseur, int $idMemoire, string $avis): array {
        // 1. Vérifier que le professeur peut valider
        $professeur = Professeur::findById($idProfesseur);
        if ($professeur === null || !$professeur->peut_valider) {
            return [
                'success' => false,
                'message' => 'Vous n\'êtes pas autorisé à refuser ce mémoire.'
            ];
        }

        // 2. Vérifier l'avis
        if (empty(trim($avis))) {
            return [
                'success' => false,
                'message' => 'Un motif de refus est obligatoire.'
            ];
        }

        // 3. Vérifier que le mémoire existe
        $memoire = Memoire::findById($idMemoire);
        if ($memoire === null) {
            return ['success' => false, 'message' => 'Mémoire introuvable.'];
        }

        // 4. Vérifier le lien
        if (!$this->estLie($idProfesseur, $idMemoire)) {
            return [
                'success' => false,
                'message' => 'Ce mémoire ne vous est pas assigné.'
            ];
        }

        // 5. Vérifier le statut
        if ($memoire->statut_validation !== 'en_attente') {
            return [
                'success' => false,
                'message' => 'Ce mémoire n\'est pas en attente de validation.'
            ];
        }

        // 6. Refuser
        if (!Memoire::refuser($idMemoire, trim($avis))) {
            return ['success' => false, 'message' => 'Erreur lors du refus.'];
        }

        return ['success' => true, 'message' => 'Mémoire refusé. L\'étudiant a été notifié.'];
    }

    // ----------------------------------------------------------------
    // Vérifier que le mémoire est lié au professeur
    // ----------------------------------------------------------------
    private function estLie(int $idProfesseur, int $idMemoire): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM participer_jury
            WHERE id_professeur = ? AND id_memoire = ?
        ");
        $stmt->execute([$idProfesseur, $idMemoire]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
