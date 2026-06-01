<?php
// entities/Professeur.php

class Professeur {
    public ?int  $id_professeur = null;
    public string $specialite   = '';
    public bool  $peut_valider  = false;

    private static string $table = 'professeur';

    // ----------------------------------------------------------------
    // Insérer un professeur
    // ----------------------------------------------------------------
    public function insert(): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            INSERT INTO " . self::$table . " (id_professeur, specialite, peut_valider)
            VALUES (?, ?, ?)
        ");
        return $stmt->execute([
            $this->id_professeur,
            $this->specialite,
            $this->peut_valider ? 1 : 0,
        ]);
    }

    // ----------------------------------------------------------------
    // Trouver par ID
    // ----------------------------------------------------------------
    public static function findById(int $id): ?self {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM " . self::$table . " WHERE id_professeur = ?");
        $stmt->execute([$id]);
        $row  = $stmt->fetch();
        if (!$row) return null;

        $p               = new self();
        $p->id_professeur = $row['id_professeur'];
        $p->specialite    = $row['specialite'];
        $p->peut_valider  = (bool) $row['peut_valider'];
        return $p;
    }

    // ----------------------------------------------------------------
    // Tous les professeurs avec infos utilisateur
    // ----------------------------------------------------------------
    public static function findAll(): array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->query("
            SELECT u.id_utilisateur, u.nom, u.prenom, u.email,
                   p.specialite, p.peut_valider
            FROM professeur p
            JOIN utilisateur u ON u.id_utilisateur = p.id_professeur
            ORDER BY u.nom, u.prenom
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
