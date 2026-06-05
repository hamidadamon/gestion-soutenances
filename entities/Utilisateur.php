<?php
// entities/Utilisateur.php

class Utilisateur {
    public ?int    $id_utilisateur = null;
    public string  $nom            = '';
    public string  $prenom         = '';
    public string  $email          = '';
    public string  $mot_de_passe   = '';
    public string  $role           = '';
    public string  $statut         = 'actif';

    private static string $table = 'utilisateur';

    // ----------------------------------------------------------------
    // Trouver un utilisateur par email
    // ----------------------------------------------------------------
    public static function findByEmail(string $email): ?self {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM " . self::$table . " WHERE email = ?");
        $stmt->execute([$email]);
        $row  = $stmt->fetch();

        if (!$row) return null;

        $u                = new self();
        $u->id_utilisateur = $row['id_utilisateur'];
        $u->nom            = $row['nom'];
        $u->prenom         = $row['prenom'];
        $u->email          = $row['email'];
        $u->mot_de_passe   = $row['mot_de_passe'];
        $u->role           = $row['role'];
	$u->statut = $row['statut'] ?? 'actif';

        return $u;
    }

    // ----------------------------------------------------------------
    // Trouver un utilisateur par ID
    // ----------------------------------------------------------------
    public static function findById(int $id): ?self {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM " . self::$table . " WHERE id_utilisateur = ?");
        $stmt->execute([$id]);
        $row  = $stmt->fetch();

        if (!$row) return null;

        $u                = new self();
        $u->id_utilisateur = $row['id_utilisateur'];
        $u->nom            = $row['nom'];
        $u->prenom         = $row['prenom'];
        $u->email          = $row['email'];
        $u->mot_de_passe   = $row['mot_de_passe'];
        $u->role           = $row['role'];

        return $u;
    }

    // ----------------------------------------------------------------
    // Insérer un nouvel utilisateur
    // ----------------------------------------------------------------
    public function insert(): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            INSERT INTO " . self::$table . " (nom, prenom, email, mot_de_passe, role)
            VALUES (?, ?, ?, ?, ?)
        ");

        $result = $stmt->execute([
            $this->nom,
            $this->prenom,
            $this->email,
            $this->mot_de_passe,
            $this->role,
        ]);

        if ($result) {
            $this->id_utilisateur = (int) $pdo->lastInsertId();
        }

        return $result;
    }

    // ----------------------------------------------------------------
    // Vérifier le mot de passe
    // ----------------------------------------------------------------
    public function verifierMotDePasse(string $motDePasse): bool {
        return password_verify($motDePasse, $this->mot_de_passe);
    }
}
