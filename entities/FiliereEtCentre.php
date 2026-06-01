<?php
// entities/Filiere.php

class Filiere {
    public ?int   $id_filiere   = null;
    public string $code_filiere = '';
    public string $nom_filiere  = '';

    public static function findAll(): array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->query("SELECT * FROM filiere ORDER BY nom_filiere");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public static function findById(int $id): ?array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM filiere WHERE id_filiere = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function findByCode(string $code): ?array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM filiere WHERE code_filiere = ?");
        $stmt->execute([strtoupper(trim($code))]);
        return $stmt->fetch() ?: null;
    }
}


// entities/Centre.php

class Centre {
    public ?int   $id_centre   = null;
    public string $code_centre = '';
    public string $nom_centre  = '';

    public static function findAll(): array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->query("SELECT * FROM centre ORDER BY nom_centre");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public static function findById(int $id): ?array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM centre WHERE id_centre = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function findByCode(string $code): ?array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM centre WHERE code_centre = ?");
        $stmt->execute([strtoupper(trim($code))]);
        return $stmt->fetch() ?: null;
    }
}
