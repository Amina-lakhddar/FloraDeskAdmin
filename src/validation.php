<?php
function valider($nom,$prix,$stock,$seuil,$categorie,$pdo){
    $erreurs=[];
    if(empty($nom)){
        $erreurs[]="le nom est obligatoire.";
    }

    if(!is_numeric($prix) || $prix<=0){
        $erreurs[]="le prix doit être supérieur à 0.";
    }

    if(!filter_var($stock,FILTER_VALIDATE_INT)|| $stock<0){
        $erreurs[] = "Le stock doit être un entier positif ou nul.";
    }

    return $erreurs;
}