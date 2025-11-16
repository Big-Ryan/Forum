<?php

require('actions/database.php');

//recuperation de l'id de la question à éditer
if(isset($_GET['id']) AND!empty($_GET['id'])) {

    // verifie si l'utilisateur existe en base de données
    $idOfUser = $_GET['id'];

    // verifie si l'utilisateur est connecté et si c'est la question qu'il veut modifier
    $checkIfUserExists = $bdd->prepare('SELECT pseudo, nom, prenom FROM users WHERE id =?');
    $checkIfUserExists->execute(array($idOfUser));


    if($checkIfUserExists->rowCount() > 0) {

        // Récupère les informations de l'utilisateur pour les afficher dans le formulaire de modification
        $usersInfos = $checkIfUserExists->fetch();

        // Stocke les informations de l'utilisateur dans les variables pour pouvoir les afficher dans le formulaire de modification
        $user_pseudo = $usersInfos['pseudo'];
        $user_lastname = $usersInfos['nom'];
        $user_firstname = $usersInfos['prenom'];

        // récupère les informations de la question pour les afficher dans le formulaire de modification
        $getHisQuestions = $bdd->prepare('SELECT * FROM questions WHERE id_auteur =? ORDER BY id DESC');
        $getHisQuestions->execute(array($idOfUser));

    }else {

        $errorMsg = "L'utilisateur n'existe pas!";
    }
}else {

    $errorMsg = "Aucun id de question fourni!";

}