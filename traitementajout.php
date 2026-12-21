<?php

$errors = [];

if (isset($_POST["ajout"])) {

    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $classeId = (int) ($_POST["classe_id"] ?? 0);

    // Validation
    if ($nom === "") $errors["nom"] = "nom obligatoire";
    if ($prenom === "") $errors["prenom"] = "prénom obligatoire";

    if ($email === "") {
        $errors["email"] = "email obligatoire";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "email invalide";
    } else {
        foreach ($_SESSION["etudiants"] as $etudiant) {
            if (strcasecmp($etudiant["email"], $email) === 0) {
                $errors["email"] = "cet email existe déjà";
                break;
            }
        }
    }

    if (!in_array($classeId, array_column($_SESSION["classes"], "id"))) {
        $errors["classe_id"] = "classe obligatoire";
    }

    // Enregistrement
    if (empty($errors)) {
        $ids = array_column($_SESSION["etudiants"], "id");
        $newId = $ids ? max($ids) + 1 : 1;

        $_SESSION["etudiants"][] = [
            "id"        => $newId,
            "matricule" => sprintf("E221-%03d", $newId),
            "nom"       => $nom,
            "prenom"    => $prenom,
            "email"     => $email,
            "classe_id" => $classeId
        ];

        header("Location: listeEtudiant.php");
        exit;
    }
}