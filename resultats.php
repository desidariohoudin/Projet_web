<?php
require 'db.php';

$stats = $pdo->query(
    "SELECT r.quiz_id,
            COALESCE(q.titre, MAX(r.quiz_titre), 'Quiz supprimé') AS titre,
            q.id IS NULL AS supprime,
            COUNT(*) AS tentatives,
            MAX(r.score) AS meilleur,
            MAX(r.total) AS total,
            ROUND(AVG(r.score), 1) AS moyenne
     FROM resultat r
     LEFT JOIN quiz q ON q.id = r.quiz_id
     GROUP BY r.quiz_id"
)->fetchAll();

$dernieres = $pdo->prepare(
    'SELECT score, total, date_jeu FROM resultat
     WHERE quiz_id = ? ORDER BY id DESC LIMIT 5'
);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Résultats - QUIZZEO</title>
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
        <h2>Résultats des quizz</h2>

        <?php if (!$stats): ?>
            <p>Aucun quiz n'a encore été joué.</p>
        <?php endif; ?>

        <?php foreach ($stats as $s): ?>
            <div class="carte-resultat">
                <h3>
                    <?= htmlspecialchars($s['titre']) ?>
                    <?php if ($s['supprime']): ?><small>(supprimé)</small><?php endif; ?>
                </h3>
                <p>
                    <?= $s['tentatives'] ?> tentative(s) ·
                    meilleur score : <?= $s['meilleur'] ?> / <?= $s['total'] ?> ·
                    moyenne : <?= $s['moyenne'] ?> / <?= $s['total'] ?>
                </p>

                <?php $dernieres->execute([$s['quiz_id']]); ?>
                <table>
                    <tr><th>Date</th><th>Score</th></tr>
                    <?php foreach ($dernieres->fetchAll() as $d): ?>
                        <tr>
                            <td><?= htmlspecialchars($d['date_jeu']) ?></td>
                            <td><?= $d['score'] ?> / <?= $d['total'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endforeach; ?>
    </main>
</body>
</html>