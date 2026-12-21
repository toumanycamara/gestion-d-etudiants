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
?>



<?php

$errors = [];

if (isset($_POST["ajout"])) {

    $code = strtoupper(trim($_POST["code"] ?? ""));
    $libelle = trim($_POST["libelle"] ?? "");

    // Validation
    if ($code === "") $errors["code"] = "code obligatoire";
    if ($libelle === "") $errors["libelle"] = "libellé obligatoire";

    // Pas de doublons
    foreach ($_SESSION["filieres"] as $filiere) {
        if (strcasecmp($filiere["code"], $code) === 0) {
            $errors["code"] = "ce code existe déjà";
        }
        if (strcasecmp($filiere["libelle"], $libelle) === 0) {
            $errors["libelle"] = "cette filière existe déjà";
        }
    }

    // Enregistrement
    if (empty($errors)) {
        $ids = array_column($_SESSION["filieres"], "id");

        $_SESSION["filieres"][] = [
            "id"      => $ids ? max($ids) + 1 : 1,
            "code"    => $code,
            "libelle" => $libelle
        ];

        header("Location: listeFiliere.php");
        exit;
    }
}
?>


<?php

$errors = [];

if (isset($_POST["ajout"])) {

    $libelle = trim($_POST["libelle"] ?? "");

    // Validation
    if ($libelle === "") $errors["libelle"] = "libellé obligatoire";

    // Pas de doublons
    foreach ($_SESSION["niveaux"] as $niveau) {
      
        if (strcasecmp($niveau["libelle"], $libelle) === 0) {
            $errors["libelle"] = "cet niveau existe déjà";
        }
    }

    // Enregistrement
    if (empty($errors)) {
        $ids = array_column($_SESSION["niveaux"], "id");

        $_SESSION["niveaux"][] = [
            "libelle" => $libelle
        ];

        header("Location: listeNiveau.php");
        exit;
    }
}
?>


<?php

$errors = [];

if (isset($_POST["ajout"])) {

    $libelle = trim($_POST["libelle"] ?? "");
    $filiere = trim($_POST["filiere"] ?? "");
    $niveau = trim($_POST["niveau"] ?? "");
    // Validation
    if ($libelle === "") $errors["libelle"] = "libelle obligatoire";

    // Pas de doublons
    foreach ($_SESSION["classes"] as $classe) {
        if (strcasecmp($classe["libelle"], $libelle) === 0) {
            $errors["libelle"] = "ce libelle existe déjà";
        }
        if (strcasecmp($classe["filiere_id"], $filiere) === 0) {
            $errors["filiere_id"] = "cette filière existe déjà";
        }

        if (strcasecmp($classe["niveau_id"], $niveau) === 0) {
            $errors["niveau_id"] = "cette niveau existe déjà";
        }
    }

    // Enregistrement
    if (empty($errors)) {
        $ids = array_column($_SESSION["filieres"], "id");

        $_SESSION["classes"][] = [
            "id"      => $ids ? max($ids) + 1 : 1,
            "libelle"    => $libelle,
            "filiere_id" => $filiere,
            "niveau_id" => $niveau,

        ];

        header("Location: listeClasse.php");
        exit;
    }
}
?>