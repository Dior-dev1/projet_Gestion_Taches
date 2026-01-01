<?php
session_start();
if (!isset($_SESSION['id_User']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

require_once 'DB/connexion.php';

// Récupération de l'utilisateur
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $req = $db->prepare("SELECT * FROM users WHERE id_User = :id");
    $req->execute([':id' => $id]);
    $user = $req->fetch();
}

// Mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'];
    $role  = $_POST['role'];

    $req = $db->prepare("UPDATE users SET login = :login, role = :role WHERE id_User = :id");
    $req->execute([
        ':login' => $login,
        ':role'  => $role,
        ':id'    => $id
    ]);

    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier utilisateur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white text-center">
          <h4 class="mb-0">Modifier utilisateur</h4>
        </div>
        <div class="card-body">
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Login</label>
              <input type="text" name="login" class="form-control form-control-sm" 
                     value="<?= htmlspecialchars($user['login']) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Rôle</label>
              <select name="role" class="form-select form-select-sm">
                <option value="admin" <?= $user['role']==='admin' ? 'selected' : '' ?>>Admin</option>
                <option value="user" <?= $user['role']==='user' ? 'selected' : '' ?>>Utilisateur</option>
              </select>
            </div>
            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-primary btn-sm px-4">Enregistrer</button>
              <a href="admin.php" class="btn btn-secondary btn-sm px-4">Annuler</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
