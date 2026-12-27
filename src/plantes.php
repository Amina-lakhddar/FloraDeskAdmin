<?php
// reccuperer toutes les plantes avec sa categories
function getPlantes($pdo){
    $sql="SELECT p.*,c.nom AS nom_categorie FROM plante p
    JOIN categorie c
    ON p.id_categorie=c.id_categorie
    ORDER BY p.nom";

     $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
};


// reccuperer une plante avec son id
function getPlanteById($pdo,$id){
    $sql="SELECT * FROM plante 
    WHERE id_plante= :id";
    $stmt=$pdo->prepare($sql);
    $stmt->execute([
        'id'=>$id
    ]);
    return $stmt->fetch();
};

// Ajouter une plante
function addPlante($pdo,$nom,$prix_vente,$stock,$seuil_alerte,$id_categorie){
    $sql="INSERT INTO plante(nom,prix_vente,stock,seuil_alerte,id_categorie) 
    VALUES (:nom, :prix_vente, :stock, :seuil_alerte, :id_categorie)";

    $stmt=$pdo->prepare($sql);
    return $stmt->execute([
        'nom'=>$nom,
        'prix_vente'=>$prix_vente,
        'stock'=>$stock,
        'seuil_alerte'=>$seuil_alerte,
        'id_categorie'=>$id_categorie
    ]);
};

// Modifier plante
function updatePlante($pdo,$id,$nom,$prix_vente,$stock,$seuil_alerte,$id_categorie){
    $sql="UPDATE plante 
    SET nom=:nom,prix_vente=:prix_vente,stock=:stock,seuil_alerte=:seuil_alerte,id_categorie = :id_categorie 
    WHERE id_plante = :id";

    $stmt=$pdo->prepare($sql);
    return $stmt->execute([
         'id' =>$id,
        'nom' => $nom,
        'prix_vente' => $prix_vente,
        'stock' => $stock,
        'seuil_alerte' => $seuil_alerte,
        'id_categorie' => $id_categorie
    ]);
};

// Supprimer une plante
function supprimerPlante($pdo,$id){
    try{
        $pdo->beginTransaction();
        $sql="DELETE FROM fournir WHERE id_plante=:id";
        $stmt=$sql->prepare($sql);
        $stmt->execute(['id'=> $id]);

        $sql="DELETE FROM plante WHERE id_plante=:id";
        $stmt=$sql->prepare($sql);
        $stmt->execute(['id' => $id]);

        $pdo->commit();

        return $stmt->rowCount();
    }catch(PDOException $e){
        if($pdo->inTransaction()){
            $pdo->rollBack();
        }

        throw $e;
    }
}