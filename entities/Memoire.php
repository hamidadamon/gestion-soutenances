<?php
// entities/Memoire.php

class Memoire {
    public ?int    $id_memoire        = null;
    public string  $titre             = '';
    public string  $resume            = '';
    public string  $fichier_pdf       = '';
    public int     $annee             = 0;
    public string  $statut_validation = 'en_attente';
    public ?string $avis_refus        = null;
    public ?string $date_depot        = null;
    public ?string $date_validation   = null;
    public int     $id_etudiant       = 0;

    private static string $table = 'memoire';

    // ----------------------------------------------------------------
    // Insérer un mémoire (premier dépôt)
    // ----------------------------------------------------------------
    public function insert(): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            INSERT INTO " . self::$table . "
                (titre, resume, fichier_pdf, annee, statut_validation, id_etudiant)
            VALUES (?, ?, ?, ?, 'en_attente', ?)
        ");
        $result = $stmt->execute([
            $this->titre,
            $this->resume,
            $this->fichier_pdf,
            $this->annee,
            $this->id_etudiant,
        ]);
        if ($result) {
            $this->id_memoire = (int) $pdo->lastInsertId();
        }
        return $result;
    }

    // ----------------------------------------------------------------
    // Mettre à jour (re-soumission) — remet en attente
    // ----------------------------------------------------------------
    public function update(): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            UPDATE " . self::$table . "
            SET titre             = ?,
                resume            = ?,
                fichier_pdf       = ?,
                annee             = ?,
                statut_validation = 'en_attente',
                avis_refus        = NULL,
                date_depot        = NOW(),
                date_validation   = NULL
            WHERE id_memoire = ? AND id_etudiant = ?
        ");
        return $stmt->execute([
            $this->titre,
            $this->resume,
            $this->fichier_pdf,
            $this->annee,
            $this->id_memoire,
            $this->id_etudiant,
        ]);
    }

    // ----------------------------------------------------------------
    // Valider un mémoire (statut → accepte)
    // ----------------------------------------------------------------
    public static function valider(int $id): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            UPDATE " . self::$table . "
            SET statut_validation = 'accepte',
                date_validation   = NOW(),
                avis_refus        = NULL
            WHERE id_memoire = ?
        ");
        return $stmt->execute([$id]);
    }

    // ----------------------------------------------------------------
    // Refuser un mémoire (statut → refuse)
    // ----------------------------------------------------------------
    public static function refuser(int $id, string $avis): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            UPDATE " . self::$table . "
            SET statut_validation = 'refuse',
                avis_refus        = ?,
                date_validation   = NOW()
            WHERE id_memoire = ?
        ");
        return $stmt->execute([$avis, $id]);
    }

    // ----------------------------------------------------------------
    // Trouver par ID étudiant (un seul mémoire par étudiant en V1)
    // ----------------------------------------------------------------
    public static function findByEtudiant(int $idEtudiant): ?self {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT * FROM " . self::$table . "
            WHERE id_etudiant = ?
            LIMIT 1
        ");
        $stmt->execute([$idEtudiant]);
        $row = $stmt->fetch();
        if (!$row) return null;
        return self::hydrate($row);
    }

    // ----------------------------------------------------------------
    // Trouver par ID
    // ----------------------------------------------------------------
    public static function findById(int $id): ?self {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT * FROM " . self::$table . " WHERE id_memoire = ?
        ");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) return null;
        return self::hydrate($row);
    }

    // ----------------------------------------------------------------
    // Mémoires publics (acceptés) avec filtres
    // ----------------------------------------------------------------
    public static function findEnLigne(array $filtres = []): array {
        $pdo    = Database::getInstance();
        $sql    = "
            SELECT m.*, u.nom, u.prenom,
                   f.nom_filiere, c.nom_centre
            FROM " . self::$table . " m
            JOIN etudiant    e ON e.id_etudiant    = m.id_etudiant
            JOIN utilisateur u ON u.id_utilisateur = e.id_etudiant
            JOIN filiere     f ON f.id_filiere     = e.id_filiere
            JOIN centre      c ON c.id_centre      = e.id_centre
            WHERE m.statut_validation = 'accepte'
        ";
        $params = [];

        if (!empty($filtres['filiere'])) {
            $sql     .= " AND e.id_filiere = ?";
            $params[] = $filtres['filiere'];
        }
        if (!empty($filtres['centre'])) {
            $sql     .= " AND e.id_centre = ?";
            $params[] = $filtres['centre'];
        }
        if (!empty($filtres['annee'])) {
            $sql     .= " AND m.annee = ?";
            $params[] = $filtres['annee'];
        }
        if (!empty($filtres['professeur'])) {
            $sql     .= " AND EXISTS (
                SELECT 1 FROM participer_jury pj
                WHERE pj.id_memoire    = m.id_memoire
                AND   pj.id_professeur = ?
            )";
            $params[] = $filtres['professeur'];
        }
        if (!empty($filtres['recherche'])) {
            $sql     .= " AND (m.titre LIKE ? OR m.resume LIKE ?)";
            $params[] = '%' . $filtres['recherche'] . '%';
            $params[] = '%' . $filtres['recherche'] . '%';
        }

        $sql .= " ORDER BY m.date_validation DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // ----------------------------------------------------------------
    // Mémoires en attente pour un professeur donné
    // ----------------------------------------------------------------
    public static function findEnAttenteParProfesseur(int $idProfesseur): array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT m.*, u.nom, u.prenom,
                   f.nom_filiere, c.nom_centre
            FROM " . self::$table . " m
            JOIN participer_jury pj ON pj.id_memoire    = m.id_memoire
            JOIN etudiant        e  ON e.id_etudiant    = m.id_etudiant
            JOIN utilisateur     u  ON u.id_utilisateur = e.id_etudiant
            JOIN filiere         f  ON f.id_filiere     = e.id_filiere
            JOIN centre          c  ON c.id_centre      = e.id_centre
            WHERE pj.id_professeur    = ?
            AND   m.statut_validation = 'en_attente'
            ORDER BY m.date_depot DESC
        ");
        $stmt->execute([$idProfesseur]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // ----------------------------------------------------------------
    // Hydrater un objet Memoire depuis un tableau
    // ----------------------------------------------------------------
    private static function hydrate(array $row): self {
        $m                   = new self();
        $m->id_memoire        = (int) $row['id_memoire'];
        $m->titre             = $row['titre'];
        $m->resume            = $row['resume'];
        $m->fichier_pdf       = $row['fichier_pdf'];
        $m->annee             = (int) $row['annee'];
        $m->statut_validation = $row['statut_validation'];
        $m->avis_refus        = $row['avis_refus'];
        $m->date_depot        = $row['date_depot'];
        $m->date_validation   = $row['date_validation'];
        $m->id_etudiant       = (int) $row['id_etudiant'];
        return $m;
    }
}
