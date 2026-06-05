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
    public ?int    $id_etudiant       = null;
    // Champs anciens mémoires sans compte
    public ?string $auteur_nom        = null;
    public ?string $jury_nom          = null;
    // Champs joints
    public string  $nom               = '';
    public string  $prenom            = '';
    public string  $nom_filiere       = '';
    public string  $nom_centre        = '';
    public string  $president_nom     = '';
    public string  $president_prenom  = '';

    private static string $table = 'memoire';

    public function insert(): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            INSERT INTO " . self::$table . "
                (titre, resume, fichier_pdf, annee, statut_validation,
                 id_etudiant, auteur_nom, jury_nom)
            VALUES (?, ?, ?, ?, 'en_attente', ?, ?, ?)
        ");
        $result = $stmt->execute([
            $this->titre, $this->resume, $this->fichier_pdf, $this->annee,
            $this->id_etudiant, $this->auteur_nom, $this->jury_nom,
        ]);
        if ($result) {
            $this->id_memoire = (int) $pdo->lastInsertId();
        }
        return $result;
    }

    // Insert pour anciens mémoires (directement accepté)
    public static function insertArchive(array $data): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            INSERT INTO " . self::$table . "
                (titre, resume, fichier_pdf, annee, statut_validation,
                 date_validation, id_etudiant, auteur_nom, jury_nom)
            VALUES (?, ?, ?, ?, 'accepte', NOW(), ?, ?, ?)
        ");
        return $stmt->execute([
            $data['titre'], $data['resume'], $data['fichier_pdf'], $data['annee'],
            $data['id_etudiant'] ?? null,
            $data['auteur_nom']  ?? null,
            $data['jury_nom']    ?? null,
        ]);
    }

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
            $this->titre, $this->resume, $this->fichier_pdf, $this->annee,
            $this->id_memoire, $this->id_etudiant,
        ]);
    }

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

    public static function findByEtudiant(int $idEtudiant): ?self {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT m.*,
                   u.nom     AS president_nom,
                   u.prenom  AS president_prenom
            FROM " . self::$table . " m
            LEFT JOIN participer_jury pj ON pj.id_memoire   = m.id_memoire
                                        AND pj.role_jury    = 'president'
            LEFT JOIN utilisateur     u  ON u.id_utilisateur = pj.id_professeur
            WHERE m.id_etudiant = ?
            LIMIT 1
        ");
        $stmt->execute([$idEtudiant]);
        $row = $stmt->fetch();
        if (!$row) return null;
        return self::hydrate($row);
    }

    public static function findById(int $id): ?self {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT m.*,
                   COALESCE(u.nom, m.auteur_nom, '')       AS nom,
                   COALESCE(u.prenom, '', '')               AS prenom,
                   COALESCE(f.nom_filiere, '')              AS nom_filiere,
                   COALESCE(c.nom_centre, '')               AS nom_centre,
                   COALESCE(up.nom, m.jury_nom, '')         AS president_nom,
                   COALESCE(up.prenom, '', '')              AS president_prenom
            FROM " . self::$table . " m
            LEFT JOIN etudiant        e  ON e.id_etudiant    = m.id_etudiant
            LEFT JOIN utilisateur     u  ON u.id_utilisateur = e.id_etudiant
            LEFT JOIN filiere         f  ON f.id_filiere     = e.id_filiere
            LEFT JOIN centre          c  ON c.id_centre      = e.id_centre
            LEFT JOIN participer_jury pj ON pj.id_memoire    = m.id_memoire
                                        AND pj.role_jury     = 'president'
            LEFT JOIN utilisateur     up ON up.id_utilisateur = pj.id_professeur
            WHERE m.id_memoire = ?
        ");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) return null;
        return self::hydrate($row);
    }

    public static function findEnLigne(array $filtres = []): array {
        $pdo    = Database::getInstance();
        $sql    = "
            SELECT m.*,
                   COALESCE(u.nom, m.auteur_nom, '')  AS nom,
                   COALESCE(u.prenom, '', '')          AS prenom,
                   COALESCE(f.nom_filiere, '')         AS nom_filiere,
                   COALESCE(c.nom_centre, '')          AS nom_centre
            FROM " . self::$table . " m
            LEFT JOIN etudiant    e  ON e.id_etudiant    = m.id_etudiant
            LEFT JOIN utilisateur u  ON u.id_utilisateur = e.id_etudiant
            LEFT JOIN filiere     f  ON f.id_filiere     = e.id_filiere
            LEFT JOIN centre      c  ON c.id_centre      = e.id_centre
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

    public static function findTous(): array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->query("
            SELECT m.*,
                   COALESCE(u.nom, m.auteur_nom, '') AS nom,
                   COALESCE(u.prenom, '', '')         AS prenom
            FROM " . self::$table . " m
            LEFT JOIN etudiant    e ON e.id_etudiant    = m.id_etudiant
            LEFT JOIN utilisateur u ON u.id_utilisateur = e.id_etudiant
            ORDER BY m.date_depot DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    private static function hydrate(array $row): self {
        $m                    = new self();
        $m->id_memoire        = (int) $row['id_memoire'];
        $m->titre             = $row['titre'];
        $m->resume            = $row['resume'];
        $m->fichier_pdf       = $row['fichier_pdf'];
        $m->annee             = (int) $row['annee'];
        $m->statut_validation = $row['statut_validation'];
        $m->avis_refus        = $row['avis_refus']      ?? null;
        $m->date_depot        = $row['date_depot']       ?? null;
        $m->date_validation   = $row['date_validation']  ?? null;
        $m->id_etudiant       = isset($row['id_etudiant']) ? (int) $row['id_etudiant'] : null;
        $m->auteur_nom        = $row['auteur_nom']       ?? null;
        $m->jury_nom          = $row['jury_nom']         ?? null;
        $m->nom               = $row['nom']              ?? '';
        $m->prenom            = $row['prenom']           ?? '';
        $m->nom_filiere       = $row['nom_filiere']      ?? '';
        $m->nom_centre        = $row['nom_centre']       ?? '';
        $m->president_nom     = $row['president_nom']    ?? '';
        $m->president_prenom  = $row['president_prenom'] ?? '';
        return $m;
    }
}