<?php
require_once 'DB/connexion.php';

function deleteUser($id) { global $db; $req = $db->prepare("DELETE FROM users WHERE id_User = :id"); return $req->execute([':id' => $id]); }
?>
