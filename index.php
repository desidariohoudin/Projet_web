<?php 
REQUIRE 'db.php'
$quizs = $pdo->query('SELECT id, titre, description FROM quiz')->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
