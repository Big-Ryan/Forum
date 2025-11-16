<?php

require('actions/database.php');

if(isset($_POST['validate'])) {

    // Check if all fields are filled in
    if(!empty($_POST['title']) AND!empty($_POST['description']) AND !empty($_POST['content'])) {

        // Sanitize and escape the input data
        $new_question_title = htmlspecialchars($_POST['title']);
        $new_question_description = htmlspecialchars($_POST['description']);
        $new_question_content = htmlspecialchars($_POST['content']);

        // Update the question in the database
        $updateQuestionQuery = $bdd->prepare('UPDATE questions SET titre =?, description =?, contenu =? WHERE id =?');
        $updateQuestionQuery->execute(array( $new_question_title, $new_question_description, $new_question_content, $_GET['id']  ));

        // Redirect to the question page
        header('Location: my-questions.php');
        
        
    }else {
        $errorMsg = "Veuillez remplir tous les champs";
    }


}