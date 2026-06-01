<?php
// entities/Like.php

class Like {
    public int $id_utilisateur = 0;
    public int $id_memoire     = 0;

    private static string $table = 'like_memoire';

    // ----------------------------------------------------------------
    // Ajouter un like
    // ----------------------------------------------------------------
    public static function ajouter(int $idUtilisateur, int $idMemoire): bool {
        if (self::existe($idUtilisateur, $idMemoire)) return false;
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            INSERT INTO " . self::$table . " (id_utilisateur, id_memoire)
            VALUES (?, ?)
        ");
        return $stmt->execute([$idUtilisateur, $idMemoire]);
    }

    // ----------------------------------------------------------------
    // Supprimer un like (unlike)
    // ----------------------------------------------------------------
    public static function supprimer(int $idUtilisateur, int $idMemoire): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            DELETE FROM " . self::$table . "
            WHERE id_utilisateur = ? AND id_memoire = ?
        ");
        return $stmt->execute([$idUtilisateur, $idMemoire]);
    }

    // ----------------------------------------------------------------
    // Vérifier si un utilisateur a déjà liké
    // ----------------------------------------------------------------
    public static function existe(int $idUtilisateur, int $idMemoire): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM " . self::$table . "
            WHERE id_utilisateur = ? AND id_memoire = ?
        ");
        $stmt->execute([$idUtilisateur, $idMemoire]);
        return (int) $stmt->fetchColumn() > 0;
    }

    // ----------------------------------------------------------------
    // Compter les likes d'un mémoire
    // ----------------------------------------------------------------
    public static function compter(int $idMemoire): int {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM " . self::$table . " WHERE id_memoire = ?
        ");
        $stmt->execute([$idMemoire]);
        return (int) $stmt->fetchColumn();
    }
}


// ================================================================
// entities/Commentaire.php
// ================================================================

class Commentaire {
    public ?int    $id_commentaire  = null;
    public int     $id_utilisateur  = 0;
    public int     $id_memoire      = 0;
    public string  $contenu         = '';
    public ?string $date_commentaire = null;
    public bool    $modere          = false;

    private static string $table = 'commentaire';

    // ----------------------------------------------------------------
    // Ajouter un commentaire
    // ----------------------------------------------------------------
    public function insert(): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            INSERT INTO " . self::$table . " (id_utilisateur, id_memoire, contenu)
            VALUES (?, ?, ?)
        ");
        $result = $stmt->execute([
            $this->id_utilisateur,
            $this->id_memoire,
            $this->contenu,
        ]);
        if ($result) {
            $this->id_commentaire = (int) Database::getInstance()->lastInsertId();
        }
        return $result;
    }

    // ----------------------------------------------------------------
    // Supprimer un commentaire (auteur ou admin)
    // ----------------------------------------------------------------
    public static function supprimer(int $idCommentaire, int $idUtilisateur, string $role): bool {
        $pdo = Database::getInstance();

        // L'admin peut tout supprimer, l'auteur uniquement le sien
        if ($role === 'admin') {
            $stmt = $pdo->prepare("DELETE FROM " . self::$table . " WHERE id_commentaire = ?");
            return $stmt->execute([$idCommentaire]);
        }

        $stmt = $pdo->prepare("
            DELETE FROM " . self::$table . "
            WHERE id_commentaire = ? AND id_utilisateur = ?
        ");
        return $stmt->execute([$idCommentaire, $idUtilisateur]);
    }

    // ----------------------------------------------------------------
    // Masquer/afficher un commentaire (admin uniquement)
    // ----------------------------------------------------------------
    public static function moderer(int $idCommentaire): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            UPDATE " . self::$table . "
            SET modere = NOT modere
            WHERE id_commentaire = ?
        ");
        return $stmt->execute([$idCommentaire]);
    }

    // ----------------------------------------------------------------
    // Tous les commentaires visibles d'un mémoire
    // ----------------------------------------------------------------
    public static function findByMemoire(int $idMemoire): array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT c.*, u.nom, u.prenom, u.role
            FROM " . self::$table . " c
            JOIN utilisateur u ON u.id_utilisateur = c.id_utilisateur
            WHERE c.id_memoire = ? AND c.modere = 0
            ORDER BY c.date_commentaire DESC
        ");
        $stmt->execute([$idMemoire]);
        return $stmt->fetchAll();
    }

    // ----------------------------------------------------------------
    // Compter les commentaires d'un mémoire
    // ----------------------------------------------------------------
    public static function compter(int $idMemoire): int {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM " . self::$table . "
            WHERE id_memoire = ? AND modere = 0
        ");
        $stmt->execute([$idMemoire]);
        return (int) $stmt->fetchColumn();
    }
}
