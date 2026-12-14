<?php
require 'db.php';

$quizs = $pdo->query('SELECT titre FROM quiz')->fetchAll();
foreach ($quizs as $quiz) {
    echo htmlspecialchars($quiz['titre']) . '<br>';
}