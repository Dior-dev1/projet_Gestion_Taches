<?php
 require_once 'config.PHP';
try {
    $db = new PDO("mysql:host=localhost;dbname=Tache_db;charset=utf8", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("Erreur de connexion : " . $e->getMessage());
}
?>