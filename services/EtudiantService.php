<?php
require_once __DIR__ . '/../entities/Memoire.php';
// Vérifier si post_max_size a été dépassé
if (empty($_POST) && !empty($_SERVER['CONTENT_LENGTH'])) {
    return [
        'success' => false,
        'message' => 'Le fichier est trop volumineux. Limite : 50 Mo maximum.'
    ];
}
class EtudiantService {

    private PDO $pdo;
    private string $uploadDir;

    public function __construct(PDO $pdo) {
        $this->pdo       = $pdo;
        $this->uploadDir = __DIR__ . '/../uploads/memoires/';

        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0775, true);
        }
    }

    /* ─────────────────────────────────────────
       SOUMETTRE UN MÉMOIRE
    ───────────────────────────────────────── */
    public function soumettreMemoire(
        int    $idEtudiant,
        int    $idProfesseur,
        string $titre,
        string $resume,
        int    $annee,
        array  $fichier
    ): array {

        // Vérifier mémoire déjà validé
        $existant = Memoire::findByEtudiant($idEtudiant);
        if ($existant && $existant->statut_validation === 'accepte') {
            return ['success' => false, 'message' => 'Votre mémoire est déjà validé.'];
        }

        // Valider le PDF
        $validationFichier = $this->validerPdf($fichier);
        if (!$validationFichier['success']) {
            return $validationFichier;
        }

        // Vérifier que le professeur peut valider
        $stmt = $this->pdo->prepare("SELECT peut_valider FROM professeur WHERE id_professeur=?");
        $stmt->execute([$idProfesseur]);
        $prof = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$prof || !$prof['peut_valider']) {
            return ['success' => false, 'message' => 'Ce professeur ne peut pas valider de mémoire.'];
        }

        // Upload fichier
        $nomFichier = $this->uploadFichier($fichier, $idEtudiant);

        $this->pdo->beginTransaction();
        try {
            if ($existant) {
                $this->supprimerFichier($existant->fichier_pdf);

                $existant->titre      = $titre;
                $existant->resume     = $resume;
                $existant->fichier_pdf = $nomFichier;
                $existant->annee      = $annee;
                $existant->update();
                $idMemoire = $existant->id_memoire;

                $this->pdo->prepare("DELETE FROM participer_jury WHERE id_memoire=? AND role_jury='president'")
                    ->execute([$idMemoire]);
            } else {
                $m = new Memoire();
                $m->id_etudiant = $idEtudiant;
                $m->titre       = $titre;
                $m->resume      = $resume;
                $m->fichier_pdf = $nomFichier;
                $m->annee       = $annee;
                $m->insert();
                // Récupérer l'id inséré
                $idMemoire = (int) Database::getInstance()->lastInsertId();
            }

            // Lier le professeur président
            $this->pdo->prepare(
                "INSERT INTO participer_jury (id_professeur, id_memoire, role_jury)
                 VALUES (?, ?, 'president')
                 ON DUPLICATE KEY UPDATE role_jury='president'"
            )->execute([$idProfesseur, $idMemoire]);

            $this->pdo->commit();
            $this->notifierProfesseur($idProfesseur, $idMemoire);

            return ['success' => true, 'id_memoire' => $idMemoire];

        } catch (Exception $e) {
            $this->pdo->rollBack();
            $this->supprimerFichier($nomFichier);
            return ['success' => false, 'message' => 'Erreur lors de la soumission : ' . $e->getMessage()];
        }
    }

    /* ─────────────────────────────────────────
       MODIFIER UN MÉMOIRE EXISTANT
    ───────────────────────────────────────── */
    public function modifierMemoire(
        int    $idMemoire,
        int    $idProfesseur,
        string $titre,
        string $resume,
        int    $annee,
        ?array $fichier
    ): array {

        $memoire = Memoire::findById($idMemoire);
        if (!$memoire) {
            return ['success' => false, 'message' => 'Mémoire introuvable.'];
        }
        if ($memoire->statut_validation === 'accepte') {
            return ['success' => false, 'message' => 'Impossible de modifier un mémoire validé.'];
        }

        // Nouveau fichier ?
        if ($fichier && $fichier['error'] === UPLOAD_ERR_OK) {
            $validationFichier = $this->validerPdf($fichier);
            if (!$validationFichier['success']) {
                return $validationFichier;
            }
            $this->supprimerFichier($memoire->fichier_pdf);
            $memoire->fichier_pdf = $this->uploadFichier($fichier, $memoire->id_etudiant);
        }

        $this->pdo->beginTransaction();
        try {
            $memoire->titre  = $titre;
            $memoire->resume = $resume;
            $memoire->annee  = $annee;
            $memoire->update();

            // Mettre à jour le président si changé
            $stmt = $this->pdo->prepare(
                "SELECT id_professeur FROM participer_jury WHERE id_memoire=? AND role_jury='president'"
            );
            $stmt->execute([$idMemoire]);
            $presidentActuel = $stmt->fetchColumn();

            if ($presidentActuel != $idProfesseur) {
                $this->pdo->prepare("DELETE FROM participer_jury WHERE id_memoire=? AND role_jury='president'")
                    ->execute([$idMemoire]);
                $this->pdo->prepare(
                    "INSERT INTO participer_jury (id_professeur, id_memoire, role_jury) VALUES (?, ?, 'president')"
                )->execute([$idProfesseur, $idMemoire]);
            }

            $this->pdo->commit();
            $this->notifierProfesseur($idProfesseur, $idMemoire);

            return ['success' => true];

        } catch (Exception $e) {
            $this->pdo->rollBack();
            return ['success' => false, 'message' => 'Erreur : ' . $e->getMessage()];
        }
    }

    /* ─────────────────────────────────────────
       VALIDER UN FICHIER PDF
    ───────────────────────────────────────── */
    private function validerPdf(array $fichier): array {
        if ($fichier['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => "Erreur lors de l'upload du fichier."];
        }
        if ($fichier['size'] > 20 * 1024 * 1024) {
            return ['success' => false, 'message' => 'Fichier trop volumineux (max 20 Mo).'];
        }
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($fichier['tmp_name']);
        if ($mime !== 'application/pdf') {
            return ['success' => false, 'message' => 'Le fichier doit être un PDF.'];
        }
        return ['success' => true];
    }

    /* ─────────────────────────────────────────
       UPLOADER LE FICHIER
    ───────────────────────────────────────── */
    private function uploadFichier(array $fichier, int $idEtudiant): string {
        $nomFichier  = 'memoire_' . $idEtudiant . '_' . time() . '.pdf';
        $destination = $this->uploadDir . $nomFichier;
        move_uploaded_file($fichier['tmp_name'], $destination);
        return $nomFichier;
    }

    /* ─────────────────────────────────────────
       SUPPRIMER UN FICHIER
    ───────────────────────────────────────── */
    private function supprimerFichier(?string $nomFichier): void {
        if ($nomFichier) {
            $chemin = $this->uploadDir . $nomFichier;
            if (file_exists($chemin)) {
                unlink($chemin);
            }
        }
    }

    /* ─────────────────────────────────────────
       NOTIFIER LE PROFESSEUR
    ───────────────────────────────────────── */
    private function notifierProfesseur(int $idProfesseur, int $idMemoire): void {
        $stmt = $this->pdo->prepare(
            "SELECT u.email, u.prenom, u.nom, m.titre
             FROM utilisateur u
             JOIN professeur p ON p.id_professeur = u.id_utilisateur
             JOIN memoire m ON m.id_memoire = ?
             WHERE u.id_utilisateur = ?"
        );
        $stmt->execute([$idMemoire, $idProfesseur]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) return;

        $sujet  = "Nouveau mémoire soumis — " . $data['titre'];
        $corps  = "Bonjour " . $data['prenom'] . " " . $data['nom'] . ",\n\n";
        $corps .= "Un étudiant vient de vous soumettre un mémoire pour validation :\n";
        $corps .= "Titre : " . $data['titre'] . "\n\n";
        $corps .= "Connectez-vous à la plateforme pour le consulter et prendre votre décision.\n";

        @mail($data['email'], $sujet, $corps, "From: noreply@gestion-soutenance.bj");
    }
}
