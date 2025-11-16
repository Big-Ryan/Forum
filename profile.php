<?php

session_start();
require('actions/users/showOneUserProfileAction.php');


?>



<!DOCTYPE html>
<html lang="en">
<?php include 'includes/head.php'; ?>

<body>

    <?php include 'includes/navbar.php'; ?>
    <br><br>


    <div class="container">
    <?php
    if (isset($errorMsg)) {
        echo '<p class="error">' . $errorMsg . '</p>';
    }

    if (isset($getHisQuestions)) {

    ?>
        <div class="card">
            <div class="card-body">
                <h4>@<?= $user_pseudo; ?></h4>
                <hr>
                <p><?= $user_lastname . ' ' . $user_firstname; ?></p>
            </div>
        </div>
        <br>
    <?php

    while ($question = $getHisQuestions->fetch()) {

        ?>

        <div class="card">
            <div class="card-header">
                <h3>Titre de la question : <?= $question['titre'];?></h3>
            </div>
            <div class="card-body">
                <p>Description : <?= $question['description'];?></p>
            </div>
            <div class="card-footer">
                <p>Publié par : <?= $question['pseudo_auteur'];?> le <?= $question['date_publication'];?></p>
            </div>
        </div>
        <br>
 
       <?php

    }
    }
    ?>
    </div>

</body>
</html>