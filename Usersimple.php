<?php
session_start();
require_once 'DB/connexion.php';
require_once 'DB/tache.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_User']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit;
}

//supprission tache
if (isset($_GET['delete'])) {
    deleteTache((int) $_GET['delete']);
}

// Récupérer uniquement les tâches de l'utilisateur connecté
$sqlT = "SELECT id, titre, Descriptions, Statut, date_cre 
         FROM taches 
         WHERE id_User = :idUser";
$stmtT = $db->prepare($sqlT);
$stmtT->execute([':idUser' => $_SESSION['id_User']]);
$taches = $stmtT->fetchAll();


// Marquer une tâche comme terminée
if (isset($_GET['done'])) {
    $idDone = (int) $_GET['done'];
    $sql = "UPDATE taches SET Statut = 'terminé' WHERE id = :id AND id_User = :idUser";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':id' => $idDone,
        ':idUser' => $_SESSION['id_User']
    ]);
    header("Location: Usersimple.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mes tâches</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-10">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white text-center">
          <h4 class="mb-0">Mes tâches</h4>
        </div>
        <div class="card-body">
          <table class="table table-hover table-striped align-middle">
            <thead class="table-dark text-center">
              <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Description</th>
                <th>Statut</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($taches): ?>
                <?php foreach ($taches as $t): ?>
                <tr>
                  <td><?= htmlspecialchars($t['id']) ?></td>
                  <td><?= htmlspecialchars($t['titre']) ?></td>
                  <td><?= htmlspecialchars($t['Descriptions']) ?></td>
                  <td class="text-center">
                    <span class="badge <?= $t['Statut']==='terminé' ? 'bg-success' : 'bg-warning' ?>">
                      <?= htmlspecialchars($t['Statut']) ?>
                    </span>
                  </td>
                  <td><?= htmlspecialchars($t['date_cre']) ?></td>
                  <td class="text-center">
                    <a href="TacheUser.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-warning me-1">Modifier</a>
                   <a href="Usersimple.php?delete=<?= $t['id'] ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Supprimer cette tâche ?');">Supprimer</a>
                 <a href="Usersimple.php?done=<?= $t['id'] ?>" 
                    class="btn btn-sm btn-success me-1"
                    onclick="return confirm('Marquer cette tâche comme terminée ?');">
                    Terminer
                  </a>

                 </td>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="6" class="text-center">Aucune tâche trouvée</td></tr>
              <?php endif; ?>
              
            </tbody>
          

          </table>

          <div class="text-center mt-3">
              <a href="ajoutTacheUser.php" class="btn btn-success">Ajouter une tâche</a>
            <a href="deconnexion.php" class="btn btn-outline-danger btn-sm px-4">Déconnexion</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
