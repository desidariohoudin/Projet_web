<?php
require 'db.php';

function questionValide(array $q): bool
{
    $reps = array_map('trim', $q['reponses'] ?? []);

    return trim($q['enonce'] ?? '') !== ''
        && count($reps) === 4
        && !in_array('', $reps, true)
        && isset($reps[$q['correcte'] ?? '']);
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $questions = $_POST['questions'] ?? [];

    $valide = $titre !== ''
        && count($questions) === 5
        && count(array_filter($questions, 'questionValide')) === 5;

    if (!$valide) {
        $erreur = 'Remplis tous les champs et choisis une bonne réponse par question.';
    } else {
        $insQuiz = $pdo->prepare('INSERT INTO quiz (titre, description) VALUES (?, ?)');
        $insQuestion = $pdo->prepare('INSERT INTO question (quiz_id, enonce) VALUES (?, ?)');
        $insReponse = $pdo->prepare(
            'INSERT INTO reponse (question_id, texte, est_correcte) VALUES (?, ?, ?)'
        );

        $pdo->beginTransaction();

        $insQuiz->execute([$titre, $description]);
        $quizId = $pdo->lastInsertId();

        foreach ($questions as $q) {
            $insQuestion->execute([$quizId, trim($q['enonce'])]);
            $questionId = $pdo->lastInsertId();

            foreach ($q['reponses'] as $index => $texte) {
                $estCorrecte = (string) $index === (string) $q['correcte'] ? 1 : 0;
                $insReponse->execute([$questionId, trim($texte), $estCorrecte]);
            }
        }

        $pdo->commit();
        header('Location: quiz.php?id=' . $quizId);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer un quiz - QUIZZEO</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>
            <a href="index.php">
                <span class="bleu">Q</span><span class="rouge">UIZZE</span><span class="jaune">O</span>
            </a>
        </h1>
    </header>

    <main>
        <h2>Créer un quiz</h2>

        <?php if ($erreur): ?>
            <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <form method="post">
            <label>Titre du quiz
                <input type="text" name="titre" required>
            </label>
            <label>Description
                <input type="text" name="description">
            </label>

            <?php for ($i = 1; $i <= 5; $i++): ?>
                <fieldset>
                    <legend>Question <?= $i ?></legend>
                    <input type="text" name="questions[<?= $i ?>][enonce]"
                           placeholder="Ta question" required>

                    <?php for ($j = 0; $j < 4; $j++): ?>
                        <div class="ligne-reponse">
                            <input type="radio" name="questions[<?= $i ?>][correcte]"
                                   value="<?= $j ?>" required>
                            <input type="text" name="questions[<?= $i ?>][reponses][<?= $j ?>]"
                                   placeholder="Réponse <?= $j + 1 ?>" required>
                        </div>
                    <?php endfor; ?>
                    <small>Coche le rond devant la bonne réponse.</small>
                </fieldset>
            <?php endfor; ?>

            <button type="submit" class="bouton">Créer le quiz</button>
        </form>
        <p><a href="index.php">← Retour</a></p>
    </main>
</body>
</html>