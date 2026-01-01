<?php
session_start();
require_once 'DB/connexion.php'; // fichier PDO


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = $_POST['login'];
    $password = sha1($_POST['password']); // hachage SHA1

    // Vérification en base
    $sql = "SELECT * FROM users WHERE login = ? AND mot_de_passe = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$login, $password]);
    $user = $stmt->fetch();

    if ($user) {
        // Création de la session
        $_SESSION['id_User'] = $user['id_User'];
        $_SESSION['login']   = $user['login'];
        $_SESSION['role']    = $user['role'];

        // Redirection selon rôle
        if ($user['role'] === 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: Usersimple.php");
        }
        exit;
    } else {
        echo "<p class='text-danger text-center'>Login ou mot de passe incorrect</p>";
    }
}
?>
<?php
session_start();
if (!isset($_SESSION['id_User'])) {
    header("Location: index.php"); // retour vers login
    exit;
}
?>
