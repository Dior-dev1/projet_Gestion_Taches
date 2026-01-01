
<?php
require_once 'connexion.php';

function addTache($titre, $Descriptions, $Statut, $date_cre, $id_user) {
    global $db;
    $req = $db->prepare("INSERT INTO taches (titre, Descriptions, Statut, date_cre, id_user) 
                         VALUES (:titre, :Descriptions, :statut, :date_cre, :id_user)");
    return $req->execute([
        ':titre'        => $titre,
        ':Descriptions' => $Descriptions,
        ':statut'       => $Statut,
        ':date_cre'     => $date_cre,
        ':id_user'      => $id_user
    ]);
}



function getTache() {
    global $db;
    $sql = "SELECT id, titre, Descriptions, Statut, date_cre
            FROM taches
            ORDER BY id DESC";
    return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}


function getOneTache($id) {
    global $db;
    $req = $db->prepare("SELECT t.id, t.titre, t.Descriptions, t.Statut, t.date_cre, t.id_User 
                         FROM taches t 
                         WHERE t.id = :id");
    $req->execute([':id' => $id]);
    return $req->fetch();
}

 // Mettre à jour une tâche function 

function updateTache($id, $titre, $description, $statut, $date_creation) {
    global $db;
    $sql = "UPDATE taches SET titre=:titre, Descriptions=:description, Statut=:statut, date_cre=:date_creation WHERE id=:id";
    $req = $db->prepare($sql);
    return $req->execute([':titre'=>$titre, ':description'=>$description, ':statut'=>$statut,':date_creation'=>$date_creation, ':id'=>$id]);
}

function deleteTache($id) {
    global $db;
    $req = $db->prepare("DELETE FROM taches WHERE id = :id");
    return $req->execute([':id'=>$id]);
}

function getTaches($db, $search = '', $statut = '') {
    $sql = "SELECT t.id, t.titre, t.Descriptions, t.Statut, t.date_cre, u.login
            FROM taches t
            JOIN users u ON t.id_User = u.id_User";
    $params = [];
    $conds = [];

    if ($search !== '') {
        $conds[] = "(t.titre LIKE :search OR t.Descriptions LIKE :search)";
        $params[':search'] = "%$search%";
    }
    if ($statut !== '') {
        $conds[] = "t.Statut = :statut";
        $params[':statut'] = $statut;
    }
    if ($conds) {
        $sql .= " WHERE " . implode(" AND ", $conds);
    }

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
