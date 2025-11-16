<?php

require('actions/database.php');

//verifie si l'id de la question est bien fourni et si la question existe bien en base de données 
if(isset($_GET['id']) AND !empty($_GET['id'])) {

    //récupère les informations de la question pour les afficher dans le formulaire de modification ou de suppression
    $idOfTheQuestion = $_GET['id'];
    $checkIfQuestionExists = $bdd->prepare('SELECT * FROM questions WHERE id =?');
    $checkIfQuestionExists->execute(array($idOfTheQuestion));

    //vérifie si l'utilisateur connecté est l'auteur de la question
    if($checkIfQuestionExists->rowCount() > 0) {

        //récupère les informations de la question pour les afficher dans le formulaire de modification ou de suppression
        $questionInfos = $checkIfQuestionExists->fetch();

        //stocke les informations de la question dans les variables pour pouvoir les afficher dans le formulaire de modification ou de suppression
        $question_title = $questionInfos['titre'];
        $question_content = $questionInfos['contenu'];
        $question_id_author = $questionInfos['id_auteur'];
        $question_pseudo_author = $questionInfos['pseudo_auteur'];
        $question_publication_date = $questionInfos['date_publication'];

    }else {
        $errorMsg = "Cette question n'existe pas.";
    }

}else {
     $errorMsg = "L'id de la question n'est pas fourni.";
}