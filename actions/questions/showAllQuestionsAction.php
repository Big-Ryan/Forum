<?php

require('actions/database.php');

//recuperation des 5 derniers questions par défaut
$getAllQuestions = $bdd->query('SELECT id, id_auteur, titre, description, pseudo_auteur, date_publication FROM questions ORDER BY id DESC LIMIT 0, 5');

//si la recherche est effectuée
if(isset($_GET['search']) AND !empty($_GET['search'])) {

    $usersSearch = $_GET['search'];

    //recherche des questions dont le titre contient le mot recherché
    $getAllQuestions = $bdd->query('SELECT id, id_auteur, titre, description, pseudo_auteur, date_publication FROM questions WHERE titre LIKE "%'.$usersSearch.'%" ORDER BY id DESC');
    
}