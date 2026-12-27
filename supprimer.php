<?php
session_start();
require_once __DIR__.'/config.php';
require_once __DIR__. '/src/plantes.php';

 if($_SERVER["REQUEST_METHOD"]!=="POST")
    {
          header("Location: index.php");
          exit;
    }

$id=filter_var($_POST['id_plante'] ?? '', FILTER_VALIDATE_INT);
// var_dump($pdo);
// supprimerPlante($pdo,$id);
// var_dump($pdo);*

if ($id === false || $id === null || $id <= 0) {
    $_SESSION['message'] = "ID invalide.";
    header("Location: index.php");
    exit;
}
try {
    supprimerPlante($pdo, $id);
    $_SESSION["message"] = "La plante a été supprimée avec succès !";

} catch (PDOException $e) {
    $_SESSION['message'] = "Impossible de supprimer cette plante : elle a déjà été commandée.";
}

header("Location: index.php");
exit;
