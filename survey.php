<?php
    $name = $_POST['name'];
    $age = $_POST['age'];
    $game = $_POST['game'];
    $comment = $_POST['comment'];
    echo "Hi " . $name;
    echo "<br>";
    echo " You are " . $age . " years old";
    echo "<br>";
    echo "Your favourite game is " . $game;
    echo "<br>";
    echo "You commented ". $comment;
?>
