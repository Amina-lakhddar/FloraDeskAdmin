<?php
function getPlantes($pdo){
    $sql="SELECT p.*,c.nom FROM plante p
    JOIN categorie c
    ON p.id_categorie=c.id_categorie
    ORDER BY p.nom";

     $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}