<?php
require_once 'DB/connexion.php';
require_once 'DB/tache.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TACHE APP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include_once 'layout/topbar.php'; ?>

<?php
$page = isset($_GET['page']) ? $_GET['page'] . '.php' : 'ajout.php';
$pages = scandir('action');

if (in_array($page, $pages)) {
    include_once 'action/' . $page;
} else {
    include_once 'error.php';
}
?>

</body>
</html> */


