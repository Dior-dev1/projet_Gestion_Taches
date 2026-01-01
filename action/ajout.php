<?php
session_start();
require_once '../DB/connexion.php';
require_once '../DB/tache.php';

// Vérifier que seul l'admin peut ajouter
if ($_SESSION['role'] !== 'admin') {
    die("Accès refusé : seuls les administrateurs peuvent créer des tâches.");
}

// Charger la liste des utilisateurs simples
$sql = "SELECT id_User, login FROM users WHERE role = 'user'";
$stmt = $db->query($sql);
$users = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre        = $_POST['titre'];
    $description  = $_POST['description'];
    $statut       = $_POST['statut'];
    $date_cre     = $_POST['date_creation'];
    $id_user      = (int) $_POST['id_User']; // choisi par l’admin

    $ok = addTache($titre, $description, $statut, $date_cre, $id_user);

    if ($ok) {
        header("Location: ../admin.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Erreur lors de l'ajout de la tâche.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter une tâche</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white text-center">
          <h4 class="mb-0">Ajouter une tâche</h4>
        </div>
        <div class="card-body">
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Titre</label>
              <input type="text" name="titre" class="form-control form-control-sm" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control form-control-sm" required></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Date</label>
              <input type="date" name="date_creation" class="form-control form-control-sm" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Statut</label>
              <select name="statut" class="form-select form-select-sm" required>
                <option value="en cours">En cours</option>
                <option value="terminé">Terminé</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Attribuer à l’utilisateur</label>
              <select name="id_User" class="form-select form-select-sm" required>
                <?php foreach ($users as $u): ?>
                  <option value="<?= $u['id_User'] ?>"><?= htmlspecialchars($u['login']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-success btn-sm px-4">Ajouter</button>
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
