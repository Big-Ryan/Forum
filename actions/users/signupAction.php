<?php

session_start();
require ('actions/database.php');

//validation des données reçues du formulaire sur la page signup.php et insertion des données dans la base de données si les données sont correctes.
if(isset($_POST['validate'])) {
    //vérification des données reçues du formulaire et sécurisation des données pour éviter les injections SQL.
    if(!empty($_POST['pseudo']) AND !empty($_POST['lastname']) AND !empty($_POST['firstname']) AND !empty($_POST['password'])) {
        //hashage du mot de passe pour sécuriser la base de données.
        $user_pseudo = htmlspecialchars($_POST['pseudo']);
        $user_lastname = htmlspecialchars($_POST['lastname']);
        $user_firstname = htmlspecialchars($_POST['firstname']);
        $user_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
        //vérification si le pseudo n'est pas déjà utilisé dans la base de données. Si ce n'est pas le cas, on insère les données dans la base de données.
        $checkIfUserAlreadyExists = $bdd->prepare('SELECT pseudo FROM users WHERE pseudo = ?');
        $checkIfUserAlreadyExists->execute(array($user_pseudo));
        
        if($checkIfUserAlreadyExists->rowCount() == 0) {
            //insertion des données dans la base de données.
            $insertUserOnWebsite = $bdd->prepare('INSERT INTO users(pseudo, nom, prenom, mdp) VALUES(?, ?, ?, ?)');
            $insertUserOnWebsite->execute(array($user_pseudo, $user_lastname, $user_firstname, $user_password));

            //récupère les informations de l'utilisateur qui vient de s'inscrire pour stocker ses informations dans les variables de session. ici, on récupère l'id,
            $getInfosOfThisUserReq = $bdd->prepare('SELECT id, pseudo, nom, prenom FROM users WHERE nom =? AND prenom =? AND pseudo =?');
            $getInfosOfThisUserReq->execute(array($user_lastname, $user_firstname, $user_pseudo));
            $usersInfos = $getInfosOfThisUserReq->fetch();

            //démarre une session pour stocker les informations de l'utilisateur connecté. 
            $_SESSION['auth'] = true;
            $_SESSION['id'] = $usersInfos['id'];
            $_SESSION['lastname'] = $usersInfos['nom'];
            $_SESSION['firstname'] = $usersInfos['prenom'];
            $_SESSION['pseudo'] = $usersInfos['pseudo'];

            //redirection vers la page d'accueil du forum.
            header('Location: index.php');
        }
        else {
            $errorMsg = "Ce pseudo est déjà utilisé";
        }

    }else {
        $errorMsg = "Veuillez compléter votre formulaire";
    }
}