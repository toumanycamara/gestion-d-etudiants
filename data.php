 <?php 
  $_SESSION['niveaux'] = [
        ['id' => 1, 'libelle' => 'L1'],
        ['id' => 2, 'libelle' => 'L2'],
        ['id' => 3, 'libelle' => 'L3'],
    ];

    $_SESSION['filieres'] = [
        ['id' => 1, 'code' => 'GL',   'libelle' => 'Génie logiciel'],
        ['id' => 2, 'code' => 'RES',  'libelle' => 'Réseaux'],
        ['id' => 3, 'code' => 'DATA', 'libelle' => 'Data'],
    ];

    $_SESSION['classes'] = [
        ['id' => 1, 'libelle' => 'L2 Génie logiciel A', 'filiere_id' => 1, 'niveau_id' => 2],
        ['id' => 2, 'libelle' => 'L1 Réseaux B',        'filiere_id' => 2, 'niveau_id' => 1],
        ['id' => 3, 'libelle' => 'L3 Data A',           'filiere_id' => 3, 'niveau_id' => 3],
    ];

    $_SESSION['etudiants'] = [
        ['id' => 1, 'matricule' => 'E221-001', 'nom' => 'Diop',   'prenom' => 'Awa',    'email' => 'awa@mail.com',    'classe_id' => 1],
        ['id' => 2, 'matricule' => 'E221-002', 'nom' => 'Ndiaye', 'prenom' => 'Moussa', 'email' => 'moussa@mail.com', 'classe_id' => 2],
        ['id' => 3, 'matricule' => 'E221-003', 'nom' => 'Fall',   'prenom' => 'Fatou',  'email' => 'fatou@mail.com',  'classe_id' => 3],
    ];
    


    
    function getClasseById($id) {
    foreach ($_SESSION['classes'] as $classe) {
        if ($classe['id'] == $id) {
            return $classe['libelle'];
        }
    }
    return "classe inconnue";
}

function getfiliereById($id) {
    foreach ($_SESSION['filieres'] as $filiere) {
        if ($filiere['id'] == $id) {
            return $filiere['libelle'];
        }
    }
    return "filiere inconnue";
}

function getniveauById($id) {
    foreach ($_SESSION['niveaux'] as $niveau) {
        if ($niveau['id'] == $id) {
            return $niveau['libelle'];
        }
    }
    return "niveau inconnue";
}
    
    ?>


