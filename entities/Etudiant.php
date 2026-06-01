<?php
// entities/Etudiant.php

class Etudiant {
    public ?int   $id_etudiant      = null;
    public string $numero_etudiant  = '';
    public int    $id_filiere       = 0;
    public int    $id_centre        = 0;
    // Champs joints (utilisateur)
    public string $nom              = '';
    public string $prenom           = '';
    public string $email            = '';
    // Champs joints (filiere / centre)
    public string $nom_filiere      = '';
    public string $nom_centre       = '';

    private static string $table = 'etudiant';

    // ----------------------------------------------------------------
    // Insérer un étudiant
    // ----------------------------------------------------------------
    public function insert(): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            INSERT INTO " . self::$table . " (id_etudiant, numero_etudiant, id_filiere, id_centre)
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([
            $this->id_etudiant,
            $this->numero_etudiant,
            $this->id_filiere,
            $this->id_centre,
        ]);
    }

    // ----------------------------------------------------------------
    // Trouver par ID utilisateur — avec jointures complètes
    // ----------------------------------------------------------------
    public static function findById(int $id): ?self {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT e.*, u.nom, u.prenom, u.email,
                   f.nom_filiere, c.nom_centre
            FROM etudiant e
            JOIN utilisateur u ON u.id_utilisateur = e.id_etudiant
            JOIN filiere     f ON f.id_filiere     = e.id_filiere
            JOIN centre      c ON c.id_centre      = e.id_centre
            WHERE e.id_etudiant = ?
        ");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) return null;

        $e                  = new self();
        $e->id_etudiant     = (int) $row['id_etudiant'];
        $e->numero_etudiant = $row['numero_etudiant'] ?? '';
        $e->id_filiere      = (int) $row['id_filiere'];
        $e->id_centre       = (int) $row['id_centre'];
        $e->nom             = $row['nom'];
        $e->prenom          = $row['prenom'];
        $e->email           = $row['email'];
        $e->nom_filiere     = $row['nom_filiere'];
        $e->nom_centre      = $row['nom_centre'];
        return $e;
    }

    // ----------------------------------------------------------------
    // Tous les étudiants avec infos utilisateur
    // ----------------------------------------------------------------
    public static function findAll(): array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->query("
            SELECT u.id_utilisateur, u.nom, u.prenom, u.email,
                   e.numero_etudiant, f.nom_filiere, c.nom_centre
            FROM etudiant e
            JOIN utilisateur u ON u.id_utilisateur = e.id_etudiant
            JOIN filiere f     ON f.id_filiere     = e.id_filiere
            JOIN centre  c     ON c.id_centre      = e.id_centre
            ORDER BY u.nom, u.prenom
        ");
        return $stmt->fetchAll();
    }
}
