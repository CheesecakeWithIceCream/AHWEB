<?php
    $name = $_POST['name'];
    $age = $_POST['age'];
    $game = $_POST['game'];
    $comment = $_POST['comment'];
    echo "Hi " . $name . " with age of ". $age . " years old";
    echo "<br>";
    echo "Your favourite game is " . $game . " and you commented ". $comment;
?>