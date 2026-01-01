<?php
session_start();
require_once '../DB/connexion.php';
require_once '../DB/tache.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_User'])) {
    header("Location: admin.php");
    exit;
}

// Récupérer l'ID envoyé dans l'URL ou le POST
$id = isset($_GET['id']) ? (int) $_GET['id'] : ((int)($_POST['id'] ?? 0));
if ($id <= 0) {
    die('ID de tâche invalide.');
}

// Charger la tâche
$tache = getOneTache($id);
if (!$tache) {
    die('Tâche introuvable.');
}

// Charger la liste des utilisateurs
$sql = "SELECT id_User, login FROM users WHERE role = 'user'";
$stmt = $db->query($sql);
$users = $stmt->fetchAll();

// Si on clique sur Modifier
if (isset($_POST['modifier'])) {
    $titre        = $_POST['titre'];
    $description  = $_POST['description'];
    $date_creation= $_POST['date_creation'];
    $statut       = $_POST['statut'];
    $id_user      = (int) $_POST['id_User'];

    $req = $db->prepare("UPDATE taches 
                         SET titre = :titre, Descriptions = :description, Statut = :statut, date_cre = :date_cre, id_User = :id_User
                         WHERE id = :id");
    $req->execute([
        ':titre'       => $titre,
        ':description' => $description,
        ':statut'      => $statut,
        ':date_cre'    => $date_creation,
        ':id_User'     => $id_user,
        ':id'          => $id
    ]);

    header("Location: ../admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier tâche</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white text-center">
          <h4 class="mb-0">Modifier tâche</h4>
        </div>
        <div class="card-body">
          <form method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

            <div class="mb-3">
              <label class="form-label">Titre</label>
              <input type="text" name="titre" class="form-control form-control-sm" 
                     value="<?= htmlspecialchars($tache['titre']) ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control form-control-sm" required><?= htmlspecialchars($tache['Descriptions']) ?></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label">Date</label>
              <input type="date" name="date_creation" class="form-control form-control-sm" 
                     value="<?= htmlspecialchars($tache['date_cre']) ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Statut</label>
              <select name="statut" class="form-select form-select-sm" required>
                <option value="en cours" <?= $tache['Statut']==='en cours' ? 'selected' : '' ?>>En cours</option>
                <option value="terminé" <?= $tache['Statut']==='terminé' ? 'selected' : '' ?>>Terminé</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Attribuer à l’utilisateur</label>
              <select name="id_User" class="form-select form-select-sm" required>
                <?php foreach ($users as $u): ?>
                  <option value="<?= $u['id_User'] ?>" <?= $u['id_User']==$tache['id_User'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($u['login']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-primary btn-sm px-4" name="modifier">Enregistrer</button>
              <a href="../admin.php" class="btn btn-secondary btn-sm px-4">Annuler</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
