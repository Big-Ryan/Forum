<?php 

require('actions/database.php');

// verifie si l'id de la question a été fourni et si la question existe bien en base de données
if(isset($_GET['id']) AND !empty($_GET['id'])) {

    $idOfQuestion = $_GET['id'];

    // verifie si la question est de l'utilisateur connecté et si c'est la question qu'il veut modifier
    $checkIfQuestionExists = $bdd->prepare('SELECT * FROM questions WHERE id = ?');
    $checkIfQuestionExists->execute(array($idOfQuestion));

    if($checkIfQuestionExists->rowCount() > 0) {


       // récupère les informations de la question pour les afficher dans le formulaire de modification
       $questionInfos = $checkIfQuestionExists->fetch();

       if($questionInfos['id_auteur'] == $_SESSION['id']) {

        // stocke les informations de la question dans les variables pour pouvoir les afficher dans le formulaire de modification
        $questions_title = $questionInfos['titre'];
        $questions_description = $questionInfos['description'];
        $questions_content = $questionInfos['contenu'];
        
       } else {
        $errorMsg = 'Erreur : vous ne pouvez modifier que vos propres questions.';
       }
    } else {
        $errorMsg = 'Erreur : cette question n\'existe pas.';
    }

}else {
$errorMsg = 'Erreur : aucun identifiant de question fourni.';
}