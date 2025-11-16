<?php

session_start();
require ('actions/database.php');

//validation des données reçues du formulaire sur la page signup.php et insertion des données dans la base de données si les données sont correctes.
if(isset($_POST['validate'])) {
    //vérification des données reçues du formulaire et sécurisation des données pour éviter les injections SQL.
    if(!empty($_POST['pseudo']) AND !empty($_POST['password'])) {

        //Les données de user
        $user_pseudo = htmlspecialchars($_POST['pseudo']);
        $user_password = htmlspecialchars($_POST['password']);

        $checkIfUserExits = $bdd->prepare('SELECT * FROM users WHERE pseudo =?');
        $checkIfUserExits->execute(array($user_pseudo));

        if($checkIfUserExits->rowCount() > 0) {

            $usersInfos = $checkIfUserExits->fetch();
            if(password_verify($user_password, $usersInfos['mdp'])) {
             
            // Si l'utilisateur est authentifié, on démarre une session et on stocke les informations dans les variables de session    
            $_SESSION['auth'] = true;
            $_SESSION['id'] = $usersInfos['id'];
            $_SESSION['lastname'] = $usersInfos['nom'];
            $_SESSION['firstname'] = $usersInfos['prenom'];
            $_SESSION['pseudo'] = $usersInfos['pseudo'];

            header('Location: index.php');

            } else {
                  $errorMsg = "Mot de passe incorrect";
            }

        } else {
            $errorMsg = "Pseudo est incorrect";
        }
    } else {
        $errorMsg = "Veuillez compléter votre formulaire";
    }
}

