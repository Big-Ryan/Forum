<?php

session_start();
require('actions/questions/showArticleContentAction.php');
require('actions/questions/postAnswerAction.php');
require('actions/questions/showAllAnswersOfQuestionAction.php');

?>
<!DOCTYPE html>
<html lang="en">
<?php
include 'includes/head.php';
?>

<body>
    <?php include 'includes/navbar.php'; ?>
    <br><br>

    <div class="container">


        <?php

        if (isset($errorMsg)) {
            echo '<p>Error: ' . $errorMsg . '</p>';
        }

        if (isset($question_publication_date)) {
        ?>

            <section class="show-content">

                <h3>Titre de la question: <?php echo $question_title; ?></h3>
                <hr>
                <p> <?= $question_content; ?> </p>
                <hr>
                <small> Publié par: <?= '<a href="profile.php?id='.$question_id_author. '">' .$question_pseudo_author . ' </a> le ' . $question_publication_date; ?></small>

            </section>

            <br>
            <section class="show-answers">

                <form class="form-group" method="POST">
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Réponse: </label>
                        <textarea name="answer" class="form-control"></textarea>
                        <br>
                        <button class="btn btn-primary" type="submit" name="validate">Répondre</button>
                    </div>

                </form>

                <?php
                    
                    while ($answer = $allQuestion->fetch()) {

                        ?>
                        <div class="card">

                        <div class="card-header">
                        <a href="profile.php?id=<?= $answer['id_auteur']; ?>"> 
                            <?php echo $answer['pseudo_auteur'];?> 
                        </a>
                        </div>
                        <div class="card-body">
                        <?php echo $answer['contenu'];?>
                        </div>
                        </div>
                        <br>
                        <?php
                    }

                ?>          

            </section>
        <?php
        }
        ?>


    </div>

</body>

</html>