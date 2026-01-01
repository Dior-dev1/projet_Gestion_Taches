<?php
session_start();
if (isset($_SESSION['id_User'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin.php");
        exit;
    } elseif ($_SESSION['role'] === 'user') {
        header("Location: usersimple.php");
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion - TACHE APP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-sm p-4" style="max-width: 400px; width:100%;">
      <h3 class="text-center mb-4 fw-bold">
        <i class="bi bi-lock-fill"></i> Connexion
      </h3>
      <form method="post" action="login.php">
        <div class="mb-3">
          <label class="form-label">Login</label>
          <input type="text" name="login" class="form-control" placeholder="Entrez votre login" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Mot de passe</label>
          <input type="password" name="password" class="form-control" placeholder="********" required>
        </div>
        <div class="d-grid">
          <button type="submit" class="btn btn-primary fw-bold">
            <i class="bi bi-box-arrow-in-right"></i> Se connecter
          </button>
        </div>
      </form>
    </div>
  </div>

</body>
</html>
