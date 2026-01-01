<?php
session_start();
if (!isset($_SESSION['id_User']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}
require_once 'DB/connexion.php'; // connexion à la base

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST['login']);
    $password = sha1($_POST['password']); // hachage SHA1
    $role = $_POST['role'];

    // Insertion dans la table users
    $sql = "INSERT INTO users (login, mot_de_passe, role) VALUES (?, ?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([$login, $password, $role]);

    // Redirection vers le tableau de bord admin
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter un utilisateur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh;">

<div class="card shadow-sm" style="max-width: 500px; width:100%;">
  <div class="card-header bg-primary text-white text-center">
    <h4 class="mb-0">Ajouter un utilisateur</h4>
  </div>
  <div class="card-body">
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Login</label>
        <input type="text" name="login" class="form-control form-control-sm" placeholder="Nom d'utilisateur" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Mot de passe</label>
        <input type="password" name="password" class="form-control form-control-sm" placeholder="Mot de passe" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Rôle</label>
        <select name="role" class="form-select form-select-sm" required>
          <option value="user">Utilisateur simple</option>
          <option value="admin">Administrateur</option>
        </select>
      </div>
      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-success btn-sm px-4">Ajouter</button>
        <a href="admin_dashboard.php" class="btn btn-outline-secondary btn-sm px-4">Retour</a>
      </div>
    </form>
  </div>
</div>

</body>
</html>
