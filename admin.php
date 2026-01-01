<?php
session_start();
if (!isset($_SESSION['id_User']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

require_once 'DB/connexion.php'; 
require_once 'deleteUser.php';
require_once 'DB/tache.php';

// Suppression tache
if (isset($_GET['delete'])) {
    deleteTache((int) $_GET['delete']);
}

// Suppression utilisateur
if (isset($_GET['delete_User'])) {
    deleteUser((int) $_GET['delete_User']);
    header("Location: admin.php");
    exit;
}

// Récupération utilisateurs
$users = $db->query("SELECT id_User, login, role FROM users")->fetchAll();

// Statistiques
$totalTaches    = $db->query("SELECT COUNT(*) FROM taches")->fetchColumn();
$totalTerminees = $db->query("SELECT COUNT(*) FROM taches WHERE Statut='terminé'")->fetchColumn();
$totalEnCours   = $db->query("SELECT COUNT(*) FROM taches WHERE Statut='en cours'")->fetchColumn();
$totalUsers     = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();

// Recherche + Filtrage
$search = trim($_GET['search'] ?? '');
$statut = $_GET['statut'] ?? '';
$taches = getTaches($db, $search, $statut);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tableau de bord Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">Gestion des tâches</a>
    <div class="d-flex">
      <a href="deconnexion.php" class="btn btn-outline-light">Déconnexion</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h1 class="mb-4 text-center">Tableau de bord Administrateur</h1>

  <!-- Gestion utilisateurs -->
  <div class="card mb-4">
    <div class="card-header bg-primary text-white text-center">
      <h2>Gestion des utilisateurs</h2>
    </div>
    <div class="card-body">
      <table class="table table-hover table-striped table-bordered">
        <thead class="table-dark">
          <tr><th>ID</th><th>Login</th><th>Rôle</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
          <tr>
            <td><?= htmlspecialchars($u['id_User']) ?></td>
            <td><?= htmlspecialchars($u['login']) ?></td>
            <td><?= htmlspecialchars($u['role']) ?></td>
            <td>
              <a href="modifierUser.php?id=<?= $u['id_User'] ?>" class="btn btn-sm btn-warning">Modifier</a>
              <a href="admin.php?delete_User=<?= $u['id_User'] ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Supprimer cet utilisateur ?');">Supprimer</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <a href="ajouteradmin.php" class="btn btn-success">Ajouter un utilisateur</a>
    </div>
  </div>

  <!-- Gestion tâches -->
  <div class="card mb-4">
    <div class="card-header bg-primary text-white text-center">
      <h2>Gestion des tâches</h2>
    </div>
    <div class="card-body">
      <form method="get" class="d-flex mb-3">
        <select name="statut" class="form-select form-select-sm me-2">
          <option value="">-- Tous les statuts --</option>
          <option value="en cours">En cours</option>
          <option value="terminé">Terminé</option>
        </select>
        <button type="submit" class="btn btn-outline-success btn-sm">Filtrer</button>
      </form>
      <form method="get" class="d-flex mb-3">
        <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Rechercher une tâche...">
        <button type="submit" class="btn btn-outline-primary btn-sm">Rechercher</button>
      </form>
      <table class="table table-hover table-striped table-bordered">
        <thead class="table-dark">
          <tr><th>ID</th><th>Titre</th><th>Description</th><th>Statut</th><th>Date</th><th>Utilisateur</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($taches as $t): ?>
          <tr>
            <td><?= htmlspecialchars($t['id']) ?></td>
            <td><?= htmlspecialchars($t['titre']) ?></td>
            <td><?= htmlspecialchars($t['Descriptions']) ?></td>
            <td><span class="badge <?= $t['Statut']==='terminé' ? 'bg-success' : 'bg-warning' ?>"><?= htmlspecialchars($t['Statut']) ?></span></td>
            <td><?= htmlspecialchars($t['date_cre']) ?></td>
            <td><?= htmlspecialchars($t['login']) ?></td>
            <td>
              <a href="action/modifier.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
              <a href="admin.php?delete=<?= $t['id'] ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Supprimer cette tâche ?');">Supprimer</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <a href="action/ajout.php" class="btn btn-success">Ajouter une tâche</a>
    </div>
  </div>

  <!-- Statistiques -->
  <div class="row text-center mb-3">
    <div class="col-6 col-md-3 mb-2">
      <div class="card shadow-sm border-0">
        <div class="card-body p-2 bg-light rounded">
          <i class="bi bi-list-task fs-4 text-primary"></i>
          <h6 class="mt-1 mb-0">Total tâches</h6>
          <small class="fw-bold"><?= $totalTaches ?></small>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3 mb-2">
      <div class="card shadow-sm border-0">
        <div class="card-body p-2 bg-success text-white rounded">
          <i class="bi bi-check-circle fs-4"></i>
          <h6 class="mt-1 mb-0">Terminées</h6>
          <small class="fw-bold"><?= $totalTerminees ?></small>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3 mb-2">
      <div class="card shadow-sm border-0">
        <div class="card-body p-2 bg-warning rounded">
          <i class="bi bi-hourglass-split fs-4 text-dark"></i>
          <h6 class="mt-1 mb-0">En cours</h6>
          <small class="fw-bold"><?= $totalEnCours ?></small>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3 mb-2">
      <div class="card shadow-sm border-0">
        <div class="card-body p-2 bg-info text-white rounded">
        <i class="bi bi-people fs-4"></i>
        <h6 class="mt-1 mb-0">Utilisateurs</h6>
          <small class="fw-bold"><?= $totalUsers ?></small>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  body { background-color: #81a7ccff; }
  h1, h2 { font-weight: bold; }
  .card { border-radius: 10px; box-shadow: 0 4px 8px rgba(92, 32, 32, 0.1); }
  .table th { background-color: #343a40; color: white; }
  .table-hover tbody tr:hover { background-color: #7fb5e7ff; }
  .btn { border-radius: 20px; }
  .navbar { margin-bottom: 20px; }
</style>

</body>
</html>
