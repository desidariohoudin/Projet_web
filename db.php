<?php
try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/quizz.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS resultat (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            quiz_id INTEGER NOT NULL,
            quiz_titre TEXT,
            score INTEGER NOT NULL,
            total INTEGER NOT NULL,
            date_jeu TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
        )"
    );

    // Si la table existait déjà sans la colonne quiz_titre, on l'ajoute
    $colonnes = array_column($pdo->query('PRAGMA table_info(resultat)')->fetchAll(), 'name');
    if (!in_array('quiz_titre', $colonnes)) {
        $pdo->exec('ALTER TABLE resultat ADD COLUMN quiz_titre TEXT');
    }
} catch (PDOException $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}