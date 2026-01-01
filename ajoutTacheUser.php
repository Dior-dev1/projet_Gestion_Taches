<?php
session_start();
require_once 'DB/connexion.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_User']) || $_SESSION['role'] !== 'user') {
    header("Location: Usersimple.php");
    exit;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre  = trim($_POST['titre']);
    $desc   = trim($_POST['Descriptions']);
    $date   = $_POST['date_cre'];
    $statut = $_POST['Statut'];

    if ($titre !== '' && $desc !== '' && $date !== '' && $statut !== '') {
        $sql = "INSERT INTO taches (titre, Descriptions, Statut, date_cre, id_User)
                VALUES (:titre, :desc, :statut, :date_cre, :idUser)";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':titre'    => $titre,
            ':desc'     => $desc,
            ':statut'   => $statut,
            ':date_cre' => $date,
            ':idUser'   => $_SESSION['id_User']
        ]);
        header("Location: Usersimple.php");
        exit;
    } else {
        $error = "Veuillez remplir tous les champs.";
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
        <div class="card-header bg-success text-white text-center">
          <h4 class="mb-0">Ajouter une tâche</h4>
        </div>
        <div class="card-body">
          <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Titre</label>
              <input type="text" name="titre" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="Descriptions" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Date</label>
              <input type="date" name="date_cre" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Statut</label>
              <select name="Statut" class="form-select" required>
                <option value="">-- Choisir un statut --</option>
                <option value="en cours">En cours</option>
                <option value="terminé">Terminé</option>
              </select>
            </div>
            <div class="text-center">
              <button type="submit" class="btn btn-success px-4">Ajouter</button>
              <a href="Usersimple.php" class="btn btn-secondary px-4">Annuler</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
