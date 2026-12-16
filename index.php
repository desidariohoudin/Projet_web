<?php
require 'db.php';

$quizs = $pdo->query('SELECT id, titre, description FROM quiz')->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QUIZZEO</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>
            <span class="bleu">Q</span><span class="rouge">UIZZE</span><span class="jaune">O</span>
        </h1>
    </header>
    <main>
        <h2>Sélectionnez un quiz et c'est parti !</h2>
        <?php foreach ($quizs as $quiz): ?>
            <div class="ligne-quiz">
                <a class="carte" href="quiz.php?id=<?= $quiz['id'] ?>">
                    <strong><?= htmlspecialchars($quiz['titre']) ?></strong>
                    <span><?= htmlspecialchars($quiz['description']) ?></span>
                </a>

                <?php if ($quiz['id'] > 3): ?>
                    <form method="post" action="supprimer.php"
                        onsubmit="return confirm('Supprimer ce quiz définitivement ?');">
                        <input type="hidden" name="id" value="<?= $quiz['id'] ?>">
                        <button type="submit" class="supprimer">Supprimer</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <p><a class="bouton" href="creer.php">Créer un quiz</a></p>
    </main>
</body>
</html>