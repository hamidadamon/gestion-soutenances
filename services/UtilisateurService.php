<?php
// services/UtilisateurService.php

class UtilisateurService {

    // ----------------------------------------------------------------
    // Créer un compte manuellement
    // ----------------------------------------------------------------
    public function creerCompte(array $data): array {
        // 1. Validation
        $erreurs = $this->validerDonnees($data);
        if (!empty($erreurs)) {
            return ['success' => false, 'message' => implode(' ', $erreurs)];
        }

        // 2. Vérifier email unique
        if (Utilisateur::findByEmail($data['email']) !== null) {
            return ['success' => false, 'message' => 'Cet email est déjà utilisé.'];
        }

        // 3. Créer l'utilisateur de base
        $utilisateur               = new Utilisateur();
        $utilisateur->nom          = strtoupper(trim($data['nom']));
        $utilisateur->prenom       = ucfirst(strtolower(trim($data['prenom'])));
        $utilisateur->email        = strtolower(trim($data['email']));
        $utilisateur->mot_de_passe = password_hash($data['mot_de_passe'], PASSWORD_DEFAULT);
        $utilisateur->role         = $data['role'];

        if (!$utilisateur->insert()) {
            return ['success' => false, 'message' => 'Erreur lors de la création du compte.'];
        }

        // 4. Créer le profil selon le rôle
        $id = $utilisateur->id_utilisateur;

        if ($data['role'] === 'etudiant') {
            $etudiant                  = new Etudiant();
            $etudiant->id_etudiant     = $id;
            $etudiant->numero_etudiant = strtoupper(trim($data['numero_etudiant'] ?? ''));
            $etudiant->id_filiere      = (int) ($data['id_filiere'] ?? 0);
            $etudiant->id_centre       = (int) ($data['id_centre']  ?? 0);

            if (!$etudiant->insert()) {
                return ['success' => false, 'message' => 'Erreur lors de la création du profil étudiant.'];
            }
        }

        if ($data['role'] === 'professeur') {
            $professeur               = new Professeur();
            $professeur->id_professeur = $id;
            $professeur->specialite   = trim($data['specialite'] ?? '');
            $professeur->peut_valider = isset($data['peut_valider']);

            if (!$professeur->insert()) {
                return ['success' => false, 'message' => 'Erreur lors de la création du profil professeur.'];
            }
        }

        return ['success' => true, 'message' => 'Compte créé avec succès.'];
    }

    // ----------------------------------------------------------------
    // Import CSV en masse
    // Format attendu : nom,prenom,email,mot_de_passe,role,numero_etudiant,code_filiere,code_centre,specialite,peut_valider
    // ----------------------------------------------------------------
    public function importerCsv(string $cheminFichier): array {
        $resultats = ['success' => 0, 'erreurs' => [], 'total' => 0];

        if (!file_exists($cheminFichier)) {
            return ['success' => 0, 'erreurs' => ['Fichier introuvable.'], 'total' => 0];
        }

        $handle = fopen($cheminFichier, 'r');
        if (!$handle) {
            return ['success' => 0, 'erreurs' => ['Impossible d\'ouvrir le fichier.'], 'total' => 0];
        }

        // Ignorer la ligne d'en-tête
        fgetcsv($handle, 1000, ',');

        $ligne = 2;
        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            $resultats['total']++;

            if (count($row) < 5) {
                $resultats['erreurs'][] = "Ligne $ligne : format invalide (colonnes manquantes).";
                $ligne++;
                continue;
            }

            [$nom, $prenom, $email, $motDePasse, $role] = array_map('trim', $row);

            // Données supplémentaires selon le rôle
            $data = compact('nom', 'prenom', 'email', 'role');
            $data['mot_de_passe'] = $motDePasse;

            if ($role === 'etudiant') {
                $numeroEtudiant = trim($row[5] ?? '');
                $codeFiliere    = trim($row[6] ?? '');
                $codeCentre     = trim($row[7] ?? '');

                $filiere = Filiere::findByCode($codeFiliere);
                $centre  = Centre::findByCode($codeCentre);

                if (!$filiere) {
                    $resultats['erreurs'][] = "Ligne $ligne : filière '$codeFiliere' introuvable.";
                    $ligne++;
                    continue;
                }
                if (!$centre) {
                    $resultats['erreurs'][] = "Ligne $ligne : centre '$codeCentre' introuvable.";
                    $ligne++;
                    continue;
                }

                $data['numero_etudiant'] = $numeroEtudiant;
                $data['id_filiere']      = $filiere['id_filiere'];
                $data['id_centre']       = $centre['id_centre'];
            }

            if ($role === 'professeur') {
                $data['specialite']   = trim($row[8] ?? '');
                $data['peut_valider'] = strtolower(trim($row[9] ?? '')) === 'oui' ? true : null;
            }

            $resultat = $this->creerCompte($data);

            if ($resultat['success']) {
                $resultats['success']++;
            } else {
                $resultats['erreurs'][] = "Ligne $ligne ($email) : " . $resultat['message'];
            }

            $ligne++;
        }

        fclose($handle);
        return $resultats;
    }

    // ----------------------------------------------------------------
    // Validation commune
    // ----------------------------------------------------------------
    private function validerDonnees(array $data): array {
        $erreurs = [];

        if (empty(trim($data['nom'] ?? '')))    $erreurs[] = 'Le nom est requis.';
        if (empty(trim($data['prenom'] ?? ''))) $erreurs[] = 'Le prénom est requis.';

        if (empty(trim($data['email'] ?? ''))) {
            $erreurs[] = 'L\'email est requis.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'Email invalide.';
        }

        if (empty($data['mot_de_passe'] ?? '')) {
            $erreurs[] = 'Le mot de passe est requis.';
        } elseif (strlen($data['mot_de_passe']) < 6) {
            $erreurs[] = 'Le mot de passe doit contenir au moins 6 caractères.';
        }

        $rolesValides = ['etudiant', 'professeur', 'admin'];
        if (!in_array($data['role'] ?? '', $rolesValides)) {
            $erreurs[] = 'Rôle invalide.';
        }

        if (($data['role'] ?? '') === 'etudiant') {
            if (empty(trim($data['numero_etudiant'] ?? ''))) $erreurs[] = 'Le numéro étudiant est requis.';
            if (empty($data['id_filiere'] ?? ''))            $erreurs[] = 'La filière est requise.';
            if (empty($data['id_centre']  ?? ''))            $erreurs[] = 'Le centre est requis.';
        }

        return $erreurs;
    }
}
