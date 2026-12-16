<?php
require 'db.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM quiz WHERE id = ?');
$stmt->execute([$id]);
$quiz = $stmt->fetch();

if (!$quiz) {
    http_response_code(404);
    die('Quiz introuvable. <a href="index.php">Retour</a>');
}

// Récupérer les questions et leurs réponses (mélangées)
$questions = [];
$stmt = $pdo->prepare('SELECT id, enonce FROM question WHERE quiz_id = ?');
$stmt->execute([$id]);

foreach ($stmt->fetchAll() as $q) {
    $r = $pdo->prepare('SELECT id, texte, est_correcte FROM reponse WHERE question_id = ?');
    $r->execute([$q['id']]);
    $q['reponses'] = $r->fetchAll();
    usort($q['reponses'], fn($a, $b) => md5($a['id']) <=> md5($b['id']));
    $questions[] = $q;
}

// Correction si le formulaire a été envoyé
$envoye = $_SERVER['REQUEST_METHOD'] === 'POST';
$score = 0;
$resultats = [];

if ($envoye) {
    foreach ($questions as $q) {
        $choisi = (int) ($_POST['q' . $q['id']] ?? 0);
        $juste = false;
        $bonneReponse = '';

        foreach ($q['reponses'] as $rep) {
            if ($rep['est_correcte']) {
                $bonneReponse = $rep['texte'];
            }
            if ($rep['id'] === $choisi && $rep['est_correcte']) {
                $juste = true;
            }
        }

        if ($juste) {
            $score++;
        }
        $resultats[] = [
            'enonce' => $q['enonce'],
            'juste' => $juste,
            'bonne' => $bonneReponse,
        ];
    }

    $pdo->prepare('INSERT INTO resultat (quiz_id, quiz_titre, score, total) VALUES (?, ?, ?, ?)')
        ->execute([$id, $quiz['titre'], $score, count($questions)]);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($quiz['titre']) ?> - QUIZZEO</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>
    <header>
        <h1>
            <a href="index.php">
                <span class="bleu">Q</span><span class="rouge">UIZZE</span><span class="jaune">O</span>
            </a>
        </h1>
        <a class="bouton" href="resultats.php">Résultats</a>
    </header>

    <main>
        <h2><?= htmlspecialchars($quiz['titre']) ?></h2>

        <?php if ($envoye): ?>
            <h3>Ton résultat : <?= $score ?> / <?= count($questions) ?></h3>
            <ul>
                <?php foreach ($resultats as $res): ?>
                    <li>
                        <?= $res['juste'] ? '✔' : '✘' ?>
                        <?= htmlspecialchars($res['enonce']) ?>
                        <?php if (!$res['juste']): ?>
                            <br>Bonne réponse : <?= htmlspecialchars($res['bonne']) ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p>
                <a class="bouton" href="index.php">Autres quizz</a>
            </p>
        <?php else: ?>
            <form method="post">
                <?php foreach ($questions as $q): ?>
                    <fieldset>
                        <legend><?= htmlspecialchars($q['enonce']) ?></legend>
                        <?php foreach ($q['reponses'] as $rep): ?>
                            <label>
                                <input type="radio" name="q<?= $q['id'] ?>"
                                       value="<?= $rep['id'] ?>">
                                <?= htmlspecialchars($rep['texte']) ?>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                <?php endforeach; ?>
                <button type="submit">Valider mes réponses</button>
            </form>
            <p><a href="index.php">← Retour aux quizz</a></p>
        <?php endif; ?>
    </main>
</body>
</html>