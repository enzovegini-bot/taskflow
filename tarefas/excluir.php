<?php require '../config/database.php';


if ($_server['REQUEST_METHOD'] !== 'GET') {
    header('Location: index.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);

if ($id) {
    $q = $pdo->prepare('DELETE FROM tarefas WHERE id=?');
    $q->execute([$id]);
}

header('Location: index.php');
exit;
