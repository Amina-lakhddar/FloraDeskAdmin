<?php
function getCategories($pdo){
    $sql="SELECT * FROM categorie ORDER BY nom";

    $stmt=$pdo->query($sql);
    return $stmt->fetchAll();
}