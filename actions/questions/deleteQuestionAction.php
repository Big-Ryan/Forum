<?php


session_start();

if(!isset($_SESSION['auth'])) {

    header('Location: ../../login.php');
}

require('../database.php');

if(isset($_GET['id']) AND !empty($_GET['id'])) {

    $idOfTheQuestion = $_GET['id'];

    $checkIfQuestionExists = $bdd->prepare('SELECT id_auteur FROM questions WHERE id =?');
    $checkIfQuestionExists->execute(array($idOfTheQuestion));

    if($checkIfQuestionExists->rowCount() > 0) {

        $questionsInfos = $checkIfQuestionExists->fetch();

        if($questionsInfos['id_auteur'] == $_SESSION['id']) {

            $deleteQuestion = $bdd->prepare('DELETE FROM questions WHERE id =?');
            $deleteQuestion->execute(array($idOfTheQuestion));

            header('Location: ../../my-questions.php');

        }else {

            echo 'Erreur : vous n\'êtes pas l\'auteur de cette question.';
        }

    } else {

        echo 'Erreur : cette question n\'existe pas.';
    }

}else {

    echo 'Erreur : aucun id de question fourni.';
}