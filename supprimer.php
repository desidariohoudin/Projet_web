<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    if ($id > 3) {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'DELETE FROM reponse WHERE question_id IN
             (SELECT id FROM question WHERE quiz_id = ?)'
        );
        $stmt->execute([$id]);

        $stmt = $pdo->prepare('DELETE FROM question WHERE quiz_id = ?');
        $stmt->execute([$id]);

        $stmt = $pdo->prepare('DELETE FROM quiz WHERE id = ?');
        $stmt->execute([$id]);

        $pdo->commit();
    }
}

header('Location: index.php');
exit;